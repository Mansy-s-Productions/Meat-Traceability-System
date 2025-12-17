<?php

namespace App\Filament\Resources\CutBatchResource\Pages;

use App\Filament\Resources\CutBatchResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCutBatch extends EditRecord
{
    protected static string $resource = CutBatchResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}

