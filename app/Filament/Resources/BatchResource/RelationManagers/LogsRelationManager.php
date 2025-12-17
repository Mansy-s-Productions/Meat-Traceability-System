<?php

namespace App\Filament\Resources\BatchResource\RelationManagers;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class LogsRelationManager extends RelationManager
{
    protected static string $relationship = 'logs';

    protected static ?string $title = 'Activity Logs';

    public function form(Schema $form): Schema
    {
        return $form
            ->components([
                Select::make('stage')
                    ->options([
                        'import' => 'Import',
                        'cutting' => 'Cutting',
                        'storage' => 'Storage',
                        'distribution' => 'Distribution',
                        'shop' => 'Shop',
                    ])
                    ->required(),
                TextInput::make('action')
                    ->required()
                    ->maxLength(255),
                Textarea::make('note')
                    ->maxLength(65535)
                    ->columnSpanFull(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('action')
            ->columns([
                TextColumn::make('created_at')
                    ->label('Time')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('stage')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'import' => 'gray',
                        'cutting' => 'info',
                        'storage' => 'warning',
                        'distribution' => 'primary',
                        'shop' => 'success',
                        default => 'gray',
                    }),
                TextColumn::make('action'),
                TextColumn::make('note')
                    ->limit(50),
                TextColumn::make('user.name')
                    ->label('By'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('stage')
                    ->options([
                        'import' => 'Import',
                        'cutting' => 'Cutting',
                        'storage' => 'Storage',
                        'distribution' => 'Distribution',
                        'shop' => 'Shop',
                    ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
