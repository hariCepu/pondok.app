<?php

namespace App\Filament\Resources\KlasifikasiSantris\Pages;

use App\Filament\Resources\KlasifikasiSantris\KlasifikasiSantriResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewKlasifikasiSantri extends ViewRecord
{
    protected static string $resource = KlasifikasiSantriResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}