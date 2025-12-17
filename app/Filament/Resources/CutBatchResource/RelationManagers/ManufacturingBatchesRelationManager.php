<?php

namespace App\Filament\Resources\CutBatchResource\RelationManagers;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class ManufacturingBatchesRelationManager extends RelationManager
{
    protected static string $relationship = 'manufacturingBatches';

    protected static ?string $title = 'Manufacturing Batches';

    public function form(Schema $form): Schema
    {
        return $form
            ->components([
                Select::make('process_type')
                    ->options([
                        'burger' => 'Burger (برجر)',
                        'sausage' => 'Sausage (سجق)',
                        'kofta' => 'Kofta (كفتة)',
                    ])
                    ->required(),
                TextInput::make('input_weight')
                    ->required()
                    ->numeric()
                    ->suffix('kg')
                    ->minValue(0),
                TextInput::make('output_weight')
                    ->required()
                    ->numeric()
                    ->suffix('kg')
                    ->minValue(0),
                Select::make('operator_id')
                    ->relationship('operator', 'name')
                    ->searchable()
                    ->preload(),
                DateTimePicker::make('manufactured_at')
                    ->required()
                    ->default(now()),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('id')
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('Mfg #'),
                Tables\Columns\TextColumn::make('process_type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'burger' => 'primary',
                        'sausage' => 'success',
                        'kofta' => 'warning',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('input_weight')
                    ->suffix(' kg')
                    ->label('Input'),
                Tables\Columns\TextColumn::make('output_weight')
                    ->suffix(' kg')
                    ->label('Output'),
                Tables\Columns\TextColumn::make('operator.name')
                    ->label('Operator'),
                Tables\Columns\TextColumn::make('manufactured_at')
                    ->dateTime(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('process_type')
                    ->options([
                        'burger' => 'Burger',
                        'sausage' => 'Sausage',
                        'kofta' => 'Kofta',
                    ]),
            ]);
    }
}
