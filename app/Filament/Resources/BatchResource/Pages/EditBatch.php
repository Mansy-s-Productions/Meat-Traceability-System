<?php

namespace App\Filament\Resources\BatchResource\Pages;

use App\Filament\Resources\BatchResource;
use App\Models\BatchLog;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditBatch extends EditRecord
{
    protected static string $resource = BatchResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }

    protected function afterSave(): void
    {
        if ($this->record->wasChanged('status')) {
            BatchLog::create([
                'batch_id' => $this->record->id,
                'stage' => $this->record->status,
                'action' => 'status_changed',
                'note' => 'Status changed to: ' . $this->record->status,
                'user_id' => Auth::id(),
            ]);
        }
    }
}

