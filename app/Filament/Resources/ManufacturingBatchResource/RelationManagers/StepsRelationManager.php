<?php

namespace App\Filament\Resources\ManufacturingBatchResource\RelationManagers;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class StepsRelationManager extends RelationManager
{
    protected static string $relationship = 'steps';

    protected static ?string $title = 'Manufacturing Steps';

    public function form(Schema $form): Schema
    {
        return $form
            ->components([
                Select::make('step_name')
                    ->options([
                        'preparation' => 'Preparation',
                        'forming' => 'Forming',
                        'cooling' => 'Cooling',
                        'packaging' => 'Packaging',
                    ])
                    ->required(),
                TextInput::make('step_order')
                    ->required()
                    ->numeric()
                    ->default(1)
                    ->minValue(1),
                TextInput::make('duration_minutes')
                    ->numeric()
                    ->suffix('minutes'),
                Textarea::make('notes')
                    ->maxLength(65535)
                    ->columnSpanFull(),
                Select::make('operator_id')
                    ->relationship('operator', 'name')
                    ->searchable()
                    ->preload(),
                DateTimePicker::make('completed_at')
                    ->label('Completed At'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('step_name')
            ->columns([
                Tables\Columns\TextColumn::make('step_order')
                    ->label('#')
                    ->sortable(),
                Tables\Columns\TextColumn::make('step_name')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'preparation' => 'gray',
                        'forming' => 'info',
                        'cooling' => 'warning',
                        'packaging' => 'success',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('duration_minutes')
                    ->suffix(' min')
                    ->label('Duration'),
                Tables\Columns\TextColumn::make('operator.name')
                    ->label('Operator'),
                Tables\Columns\IconColumn::make('is_completed')
                    ->label('Completed')
                    ->getStateUsing(fn ($record) => $record->completed_at !== null)
                    ->boolean(),
                Tables\Columns\TextColumn::make('completed_at')
                    ->dateTime()
                    ->placeholder('Not completed'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('step_name')
                    ->options([
                        'preparation' => 'Preparation',
                        'forming' => 'Forming',
                        'cooling' => 'Cooling',
                        'packaging' => 'Packaging',
                    ]),
            ])
            ->defaultSort('step_order');
    }
}
