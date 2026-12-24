<?php

namespace App\Filament\Resources\PemakaianKendaraans\Pages;

use App\Filament\Resources\PemakaianKendaraans\PemakaianKendaraanResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePemakaianKendaraan extends CreateRecord
{
    protected static string $resource = PemakaianKendaraanResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}