<?php

namespace App\Filament\Resources\BatchResource\RelationManagers;

use App\Models\BatchLog;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class CutBatchesRelationManager extends RelationManager
{
    protected static string $relationship = 'cutBatches';

    protected static ?string $title = 'Cut Batches';

    public function form(Schema $form): Schema
    {
        return $form
            ->components([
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
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('id')
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('Cut #'),
                Tables\Columns\TextColumn::make('type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'slices' => 'primary',
                        'minced' => 'success',
                        'cubes' => 'warning',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('weight')
                    ->suffix(' kg'),
                Tables\Columns\TextColumn::make('operator.name')
                    ->label('Operator'),
                Tables\Columns\TextColumn::make('cut_at')
                    ->dateTime(),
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
            ]);
    }
}
