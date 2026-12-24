<?php

namespace App\Filament\Resources\TipeKamars\Pages;

use App\Filament\Resources\TipeKamars\TipeKamarResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewTipeKamar extends ViewRecord
{
    protected static string $resource = TipeKamarResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
