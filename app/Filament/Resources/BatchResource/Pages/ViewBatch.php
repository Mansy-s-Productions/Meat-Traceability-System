<?php

namespace App\Filament\Resources\BatchResource\Pages;

use App\Filament\Resources\BatchResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewBatch extends ViewRecord
{
    protected static string $resource = BatchResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('trace')
                ->label('Full Trace')
                ->icon('heroicon-o-magnifying-glass')
                ->color('info')
                ->url(fn () => TraceBatch::getUrl(['record' => $this->record])),
            Actions\EditAction::make(),
        ];
    }
}

