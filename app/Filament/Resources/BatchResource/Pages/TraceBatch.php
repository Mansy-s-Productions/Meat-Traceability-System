<?php

namespace App\Filament\Resources\BatchResource\Pages;

use App\Filament\Resources\BatchResource;
use App\Models\Batch;
use Filament\Resources\Pages\Page;

class TraceBatch extends Page
{
    protected static string $resource = BatchResource::class;

    protected string $view = 'filament.resources.batch-resource.pages.trace-batch';

    public Batch $record;

    public function mount(Batch $record): void
    {
        $this->record = $record->load([
            'supplier',
            'logs.user',
            'cutBatches.operator',
            'cutBatches.manufacturingBatches.operator',
            'cutBatches.manufacturingBatches.steps.operator',
            'distributions.store',
            'sales.store',
        ]);
    }

    public function getTitle(): string
    {
        return 'Trace Batch #' . $this->record->id;
    }

    public function getBreadcrumbs(): array
    {
        return [
            BatchResource::getUrl() => 'Batches',
            BatchResource::getUrl('view', ['record' => $this->record]) => 'Batch #' . $this->record->id,
            'Trace',
        ];
    }
}
