<?php

namespace App\Filament\Resources\CutBatchResource\Pages;

use App\Filament\Resources\CutBatchResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCutBatches extends ListRecords
{
    protected static string $resource = CutBatchResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}

