<?php

namespace App\Filament\Widgets;

use App\Models\Batch;
use App\Models\CutBatch;
use App\Models\Distribution;
use App\Models\Sale;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class TraceabilityOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $totalBatches = Batch::count();
        $activeBatches = Batch::whereNotIn('status', ['sold', 'spoiled'])->count();
        $spoiledBatches = Batch::where('status', 'spoiled')->count();
        $expiringBatches = Batch::where('expiry_date', '<=', now()->addDays(7))
            ->where('expiry_date', '>', now())
            ->whereNotIn('status', ['sold', 'spoiled'])
            ->count();

        return [
            Stat::make('Total Batches', $totalBatches)
                ->description('All imported batches')
                ->descriptionIcon('heroicon-m-cube')
                ->color('primary'),
            Stat::make('Active Batches', $activeBatches)
                ->description('In processing pipeline')
                ->descriptionIcon('heroicon-m-arrow-path')
                ->color('info'),
            Stat::make('Expiring Soon', $expiringBatches)
                ->description('Within 7 days')
                ->descriptionIcon('heroicon-m-clock')
                ->color($expiringBatches > 0 ? 'warning' : 'success'),
            Stat::make('Spoiled Batches', $spoiledBatches)
                ->description('Marked as spoiled')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color($spoiledBatches > 0 ? 'danger' : 'success'),
        ];
    }
}

