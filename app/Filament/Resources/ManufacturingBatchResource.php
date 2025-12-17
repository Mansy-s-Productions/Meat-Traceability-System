<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ManufacturingBatchResource\Pages;
use App\Models\ManufacturingBatch;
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

class ManufacturingBatchResource extends Resource
{
    protected static ?string $model = ManufacturingBatch::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Cog6Tooth;

    protected static ?int $navigationSort = 3;

    public static function getNavigationGroup(): ?string
    {
        return 'Traceability';
    }

    public static function form(Schema $form): Schema
    {
        return $form
            ->components([
                Section::make('Manufacturing Information')
                    ->schema([
                        Select::make('cut_batch_id')
                            ->relationship('cutBatch', 'id')
                            ->getOptionLabelFromRecordUsing(fn ($record) => "Cut #{$record->id} - {$record->type} ({$record->weight}kg)")
                            ->searchable()
                            ->preload()
                            ->required(),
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
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('Mfg #')
                    ->sortable(),
                Tables\Columns\TextColumn::make('cutBatch.batch.id')
                    ->label('Batch #')
                    ->url(fn ($record) => BatchResource::getUrl('view', ['record' => $record->cutBatch->batch_id])),
                Tables\Columns\TextColumn::make('cutBatch.id')
                    ->label('Cut #'),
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
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('steps_count')
                    ->label('Steps')
                    ->counts('steps'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('process_type')
                    ->options([
                        'burger' => 'Burger',
                        'sausage' => 'Sausage',
                        'kofta' => 'Kofta',
                    ]),
            ])
            ->defaultSort('manufactured_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            ManufacturingBatchResource\RelationManagers\StepsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListManufacturingBatches::route('/'),
            'create' => Pages\CreateManufacturingBatch::route('/create'),
            'view' => Pages\ViewManufacturingBatch::route('/{record}'),
            'edit' => Pages\EditManufacturingBatch::route('/{record}/edit'),
        ];
    }
}
