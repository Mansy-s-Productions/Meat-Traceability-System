<?php

namespace App\Filament\Resources\BatchResource\Pages;

use App\Filament\Resources\BatchResource;
use App\Models\BatchLog;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateBatch extends CreateRecord
{
    protected static string $resource = BatchResource::class;

    protected function afterCreate(): void
    {
        BatchLog::create([
            'batch_id' => $this->record->id,
            'stage' => 'import',
            'action' => 'created',
            'note' => 'Batch imported from supplier: ' . $this->record->supplier->name,
            'user_id' => Auth::id(),
        ]);
    }
}

