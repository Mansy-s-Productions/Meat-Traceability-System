<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CutBatchResource\Pages;
use App\Models\CutBatch;
use BackedEnum;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables;
use Filament\Tables\Table;

class CutBatchResource extends Resource
{
    protected static ?string $model = CutBatch::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Scissors;

    protected static ?int $navigationSort = 2;

    public static function getNavigationGroup(): ?string
    {
        return 'Traceability';
    }

    public static function form(Schema $form): Schema
    {
        return $form
            ->components([
                Section::make('Cut Batch Information')
                    ->schema([
                        Select::make('batch_id')
                            ->relationship('batch', 'id')
                            ->getOptionLabelFromRecordUsing(fn ($record) => "Batch #{$record->id} - {$record->supplier->name}")
                            ->searchable()
                            ->preload()
                            ->required(),
                        Select::make('type')
                            ->options([
                                'slices' => 'Slices (شرائح)',
                                'minced' => 'Minced (مفروم)',
                                'cubes' => 'Cubes (مكعبات)',
                            ])
                            ->required(),
                        TextInput::make('weight')
                            ->required()
                            ->numeric()
                            ->suffix('kg')
                            ->minValue(0),
                        Select::make('operator_id')
                            ->relationship('operator', 'name')
                            ->searchable()
                            ->preload(),
                        DateTimePicker::make('cut_at')
                            ->required()
                            ->default(now()),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('Cut #')
                    ->sortable(),
                Tables\Columns\TextColumn::make('batch.id')
                    ->label('Batch #')
                    ->sortable()
                    ->url(fn ($record) => BatchResource::getUrl('view', ['record' => $record->batch_id])),
                Tables\Columns\TextColumn::make('batch.supplier.name')
                    ->label('Supplier'),
                Tables\Columns\TextColumn::make('type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'slices' => 'primary',
                        'minced' => 'success',
                        'cubes' => 'warning',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('weight')
                    ->suffix(' kg')
                    ->sortable(),
                Tables\Columns\TextColumn::make('operator.name')
                    ->label('Operator'),
                Tables\Columns\TextColumn::make('cut_at')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('manufacturing_batches_count')
                    ->label('Manufactured')
                    ->counts('manufacturingBatches'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->options([
                        'slices' => 'Slices',
                        'minced' => 'Minced',
                        'cubes' => 'Cubes',
                    ]),
                Tables\Filters\SelectFilter::make('batch')
                    ->relationship('batch', 'id'),
            ])
            ->defaultSort('cut_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            CutBatchResource\RelationManagers\ManufacturingBatchesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCutBatches::route('/'),
            'create' => Pages\CreateCutBatch::route('/create'),
            'view' => Pages\ViewCutBatch::route('/{record}'),
            'edit' => Pages\EditCutBatch::route('/{record}/edit'),
        ];
    }
}
