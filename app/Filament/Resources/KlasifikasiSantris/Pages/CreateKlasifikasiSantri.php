<?php

namespace App\Filament\Resources\KlasifikasiSantris\Pages;

use App\Filament\Resources\KlasifikasiSantris\KlasifikasiSantriResource;
use Filament\Resources\Pages\CreateRecord;

class CreateKlasifikasiSantri extends CreateRecord
{
    protected static string $resource = KlasifikasiSantriResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}