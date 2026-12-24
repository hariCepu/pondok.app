<?php

namespace App\Filament\Resources\UkpKamars\Pages;

use App\Filament\Resources\UkpKamars\UkpKamarResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewUkpKamar extends ViewRecord
{
    protected static string $resource = UkpKamarResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}