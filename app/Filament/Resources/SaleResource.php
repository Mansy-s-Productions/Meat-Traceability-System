<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SaleResource\Pages;
use App\Models\Sale;
use BackedEnum;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables;
use Filament\Tables\Table;

class SaleResource extends Resource
{
    protected static ?string $model = Sale::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::ShoppingCart;

    protected static ?int $navigationSort = 5;

    public static function getNavigationGroup(): ?string
    {
        return 'Traceability';
    }

    public static function form(Schema $form): Schema
    {
        return $form
            ->components([
                Section::make('Sale Information')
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
                            ->required(),
                        DateTimePicker::make('sold_at')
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
                    ->label('Sale #')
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
                Tables\Columns\TextColumn::make('sold_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('store')
                    ->relationship('store', 'name'),
            ])
            ->defaultSort('sold_at', 'desc');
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
            'index' => Pages\ListSales::route('/'),
            'create' => Pages\CreateSale::route('/create'),
            'edit' => Pages\EditSale::route('/{record}/edit'),
        ];
    }
}
