<?php

namespace App\Filament\Resources\DistributionResource\Pages;

use App\Filament\Resources\DistributionResource;
use App\Models\BatchLog;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateDistribution extends CreateRecord
{
    protected static string $resource = DistributionResource::class;

    protected function afterCreate(): void
    {
        $this->record->batch->update(['status' => 'distribution']);

        BatchLog::create([
            'batch_id' => $this->record->batch_id,
            'stage' => 'distribution',
            'action' => 'distributed',
            'note' => "Distributed to store: {$this->record->store->name}",
            'user_id' => Auth::id(),
        ]);
    }
}

