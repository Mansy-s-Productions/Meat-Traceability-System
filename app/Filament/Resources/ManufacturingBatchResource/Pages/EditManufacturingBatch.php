<?php

namespace App\Filament\Resources\ManufacturingBatchResource\Pages;

use App\Filament\Resources\ManufacturingBatchResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditManufacturingBatch extends EditRecord
{
    protected static string $resource = ManufacturingBatchResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}

