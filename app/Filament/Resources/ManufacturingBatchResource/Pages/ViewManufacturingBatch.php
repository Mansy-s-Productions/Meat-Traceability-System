<?php

namespace App\Filament\Resources\ManufacturingBatchResource\Pages;

use App\Filament\Resources\ManufacturingBatchResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewManufacturingBatch extends ViewRecord
{
    protected static string $resource = ManufacturingBatchResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}

