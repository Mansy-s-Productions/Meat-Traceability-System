<?php

namespace App\Filament\Widgets;

use App\Models\BatchLog;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class RecentActivity extends BaseWidget
{
    protected static ?string $heading = 'Recent Activity';

    protected static ?int $sort = 3;

    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(BatchLog::query()->with(['batch.supplier', 'user'])->latest()->limit(10))
            ->columns([
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Time')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('batch.id')
                    ->label('Batch #')
                    ->url(fn ($record) => route('filament.admin.resources.batches.view', ['record' => $record->batch_id])),
                Tables\Columns\TextColumn::make('batch.supplier.name')
                    ->label('Supplier'),
                Tables\Columns\TextColumn::make('stage')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'import' => 'gray',
                        'cutting' => 'info',
                        'storage' => 'warning',
                        'distribution' => 'primary',
                        'shop' => 'success',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('action'),
                Tables\Columns\TextColumn::make('note')
                    ->limit(40),
                Tables\Columns\TextColumn::make('user.name')
                    ->label('By'),
            ])
            ->paginated(false);
    }
}
