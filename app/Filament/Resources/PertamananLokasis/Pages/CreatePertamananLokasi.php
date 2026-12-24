<?php

namespace App\Filament\Resources\PertamananLokasis\Pages;

use App\Filament\Resources\PertamananLokasis\PertamananLokasiResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePertamananLokasi extends CreateRecord
{
    protected static string $resource = PertamananLokasiResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
