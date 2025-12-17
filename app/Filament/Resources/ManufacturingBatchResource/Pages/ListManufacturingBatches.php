<?php

namespace App\Filament\Resources\ManufacturingBatchResource\Pages;

use App\Filament\Resources\ManufacturingBatchResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListManufacturingBatches extends ListRecords
{
    protected static string $resource = ManufacturingBatchResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}

