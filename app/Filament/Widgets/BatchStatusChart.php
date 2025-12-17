<?php

namespace App\Filament\Widgets;

use App\Models\Batch;
use Filament\Widgets\ChartWidget;

class BatchStatusChart extends ChartWidget
{
    protected static ?int $sort = 2;

    public function getHeading(): ?string
    {
        return 'Batches by Status';
    }

    protected function getData(): array
    {
        $statuses = Batch::selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        return [
            'datasets' => [
                [
                    'label' => 'Batches',
                    'data' => array_values($statuses),
                    'backgroundColor' => [
                        '#6b7280', // import - gray
                        '#0ea5e9', // cutting - info
                        '#f59e0b', // storage - warning
                        '#3b82f6', // distribution - primary
                        '#22c55e', // sold - success
                        '#ef4444', // spoiled - danger
                    ],
                ],
            ],
            'labels' => array_map(fn ($s) => ucfirst($s), array_keys($statuses)),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
