<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DistributionResource\Pages;
use App\Models\Distribution;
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

class DistributionResource extends Resource
{
    protected static ?string $model = Distribution::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Truck;

    protected static ?int $navigationSort = 4;

    public static function getNavigationGroup(): ?string
    {
        return 'Traceability';
    }

    public static function form(Schema $form): Schema
    {
        return $form
            ->components([
                Section::make('Distribution Information')
                    ->schema([
                        Select::make('batch_id')
                            ->relationship('batch', 'id')
                            ->getOptionLabelFromRecordUsing(fn ($record) => "Batch #{$record->id} - {$record->supplier->name} ({$record->weight}kg)")
                            ->searchable()
                            ->preload()
                            ->required(),
                        Select::make('store_id')
                            ->relationship('store', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->createOptionForm([
                                TextInput::make('name')
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('location')
                                    ->maxLength(255),
                            ]),
                        TextInput::make('vehicle')
                            ->maxLength(255),
                        DateTimePicker::make('delivered_at')
                            ->label('Delivered At'),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('Dist #')
                    ->sortable(),
                Tables\Columns\TextColumn::make('batch.id')
                    ->label('Batch #')
                    ->sortable()
                    ->url(fn ($record) => BatchResource::getUrl('view', ['record' => $record->batch_id])),
                Tables\Columns\TextColumn::make('batch.supplier.name')
                    ->label('Supplier'),
                Tables\Columns\TextColumn::make('store.name')
                    ->label('Store')
                    ->searchable(),
                Tables\Columns\TextColumn::make('store.location')
                    ->label('Location'),
                Tables\Columns\TextColumn::make('vehicle'),
                Tables\Columns\TextColumn::make('status')
                    ->getStateUsing(fn ($record) => $record->delivered_at ? 'Delivered' : 'In Transit')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Delivered' => 'success',
                        'In Transit' => 'warning',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dispatched')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('delivered_at')
                    ->dateTime()
                    ->placeholder('Not delivered')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('store')
                    ->relationship('store', 'name'),
                Tables\Filters\Filter::make('delivered')
                    ->query(fn ($query) => $query->whereNotNull('delivered_at'))
                    ->label('Delivered'),
                Tables\Filters\Filter::make('in_transit')
                    ->query(fn ($query) => $query->whereNull('delivered_at'))
                    ->label('In Transit'),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDistributions::route('/'),
            'create' => Pages\CreateDistribution::route('/create'),
            'edit' => Pages\EditDistribution::route('/{record}/edit'),
        ];
    }
}
