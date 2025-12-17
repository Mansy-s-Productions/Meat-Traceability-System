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

class DistributionsRelationManager extends RelationManager
{
    protected static string $relationship = 'distributions';

    protected static ?string $title = 'Distributions';

    public function form(Schema $form): Schema
    {
        return $form
            ->components([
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
                    ->label('Delivery Time'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('id')
            ->columns([
                Tables\Columns\TextColumn::make('store.name')
                    ->label('Store'),
                Tables\Columns\TextColumn::make('store.location')
                    ->label('Location'),
                Tables\Columns\TextColumn::make('vehicle'),
                Tables\Columns\TextColumn::make('delivered_at')
                    ->dateTime()
                    ->label('Delivered'),
                Tables\Columns\IconColumn::make('is_delivered')
                    ->label('Status')
                    ->getStateUsing(fn ($record) => $record->delivered_at !== null)
                    ->boolean(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->label('Dispatched'),
            ])
            ->filters([
                Tables\Filters\Filter::make('delivered')
                    ->query(fn ($query) => $query->whereNotNull('delivered_at'))
                    ->label('Delivered'),
                Tables\Filters\Filter::make('in_transit')
                    ->query(fn ($query) => $query->whereNull('delivered_at'))
                    ->label('In Transit'),
            ]);
    }
}
