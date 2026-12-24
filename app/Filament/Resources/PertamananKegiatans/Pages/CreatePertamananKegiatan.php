<?php

namespace App\Filament\Resources\PertamananKegiatans\Pages;

use App\Filament\Resources\PertamananKegiatans\PertamananKegiatanResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePertamananKegiatan extends CreateRecord
{
    protected static string $resource = PertamananKegiatanResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
