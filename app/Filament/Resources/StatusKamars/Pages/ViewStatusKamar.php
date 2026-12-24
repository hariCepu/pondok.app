<?php

namespace App\Filament\Resources\StatusKamars\Pages;

use App\Filament\Resources\StatusKamars\StatusKamarResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewStatusKamar extends ViewRecord
{
    protected static string $resource = StatusKamarResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
