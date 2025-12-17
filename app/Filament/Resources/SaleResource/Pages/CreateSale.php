<?php

namespace App\Filament\Resources\SaleResource\Pages;

use App\Filament\Resources\SaleResource;
use App\Models\BatchLog;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateSale extends CreateRecord
{
    protected static string $resource = SaleResource::class;

    protected function afterCreate(): void
    {
        $this->record->batch->update(['status' => 'sold']);

        BatchLog::create([
            'batch_id' => $this->record->batch_id,
            'stage' => 'shop',
            'action' => 'sold',
            'note' => "Sold at store: {$this->record->store->name}",
            'user_id' => Auth::id(),
        ]);
    }
}

