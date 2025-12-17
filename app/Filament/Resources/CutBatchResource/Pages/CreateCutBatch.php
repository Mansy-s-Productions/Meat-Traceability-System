<?php

namespace App\Filament\Resources\CutBatchResource\Pages;

use App\Filament\Resources\CutBatchResource;
use App\Models\BatchLog;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateCutBatch extends CreateRecord
{
    protected static string $resource = CutBatchResource::class;

    protected function afterCreate(): void
    {
        $this->record->batch->update(['status' => 'cutting']);

        BatchLog::create([
            'batch_id' => $this->record->batch_id,
            'stage' => 'cutting',
            'action' => 'cut_created',
            'note' => "Cut batch created: {$this->record->type} - {$this->record->weight}kg",
            'user_id' => Auth::id(),
        ]);
    }
}

