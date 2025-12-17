<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BatchResource\Pages;
use App\Models\Batch;
use BackedEnum;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BatchResource extends Resource
{
    protected static ?string $model = Batch::class;

    protected static ?string $recordTitleAttribute = 'id';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Cube;

    protected static ?int $navigationSort = 1;

    public static function getNavigationGroup(): ?string
    {
        return 'Traceability';
    }

    public static function form(Schema $form): Schema
    {
        return $form
            ->components([
                Section::make('Batch Information')
                    ->schema([
                        Select::make('supplier_id')
                            ->relationship('supplier', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->createOptionForm([
                                TextInput::make('name')
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('phone')
                                    ->tel(),
                                TextInput::make('email')
                                    ->email(),
                                TextInput::make('country'),
                            ]),
                        DatePicker::make('expiry_date')
                            ->required()
                            ->native(false),
                        TextInput::make('weight')
                            ->required()
                            ->numeric()
                            ->suffix('kg')
                            ->minValue(0),
                        Select::make('status')
                            ->options([
                                'import' => 'Imported',
                                'cutting' => 'Cutting',
                                'storage' => 'Storage',
                                'distribution' => 'Distribution',
                                'sold' => 'Sold',
                                'spoiled' => 'Spoiled',
                            ])
                            ->default('import')
                            ->required(),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('Batch #')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('supplier.name')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('weight')
                    ->suffix(' kg')
                    ->sortable(),
                TextColumn::make('expiry_date')
                    ->date()
                    ->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'import' => 'gray',
                        'cutting' => 'info',
                        'storage' => 'warning',
                        'distribution' => 'primary',
                        'sold' => 'success',
                        'spoiled' => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Imported At')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'import' => 'Imported',
                        'cutting' => 'Cutting',
                        'storage' => 'Storage',
                        'distribution' => 'Distribution',
                        'sold' => 'Sold',
                        'spoiled' => 'Spoiled',
                    ]),
                Tables\Filters\SelectFilter::make('supplier')
                    ->relationship('supplier', 'name'),
                Tables\Filters\Filter::make('expiring_soon')
                    ->query(fn ($query) => $query->where('expiry_date', '<=', now()->addDays(7)))
                    ->label('Expiring Soon'),
                Tables\Filters\Filter::make('expired')
                    ->query(fn ($query) => $query->where('expiry_date', '<', now()))
                    ->label('Expired'),
            ])
            ->recordAction('view')
            ->recordUrl(fn (Batch $record) => Pages\ViewBatch::getUrl(['record' => $record]))
            ->defaultSort('created_at', 'desc');
    }

    public static function infolist(Schema $infolist): Schema
    {
        return $infolist
            ->components([
                Section::make('Batch Information')
                    ->schema([
                        TextEntry::make('id')
                            ->label('Batch #'),
                        TextEntry::make('supplier.name'),
                        TextEntry::make('weight')
                            ->suffix(' kg'),
                        TextEntry::make('expiry_date')
                            ->date(),
                        TextEntry::make('status')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'import' => 'gray',
                                'cutting' => 'info',
                                'storage' => 'warning',
                                'distribution' => 'primary',
                                'sold' => 'success',
                                'spoiled' => 'danger',
                                default => 'gray',
                            }),
                        TextEntry::make('created_at')
                            ->label('Imported At')
                            ->dateTime(),
                    ])
                    ->columns(3),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            BatchResource\RelationManagers\LogsRelationManager::class,
            BatchResource\RelationManagers\CutBatchesRelationManager::class,
            BatchResource\RelationManagers\DistributionsRelationManager::class,
            BatchResource\RelationManagers\SalesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBatches::route('/'),
            'create' => Pages\CreateBatch::route('/create'),
            'view' => Pages\ViewBatch::route('/{record}'),
            'edit' => Pages\EditBatch::route('/{record}/edit'),
            'trace' => Pages\TraceBatch::route('/{record}/trace'),
        ];
    }
}
