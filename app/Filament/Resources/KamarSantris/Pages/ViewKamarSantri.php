<?php

namespace App\Filament\Resources\KamarSantris\Pages;

use App\Filament\Resources\KamarSantris\KamarSantriResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewKamarSantri extends ViewRecord
{
    protected static string $resource = KamarSantriResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
