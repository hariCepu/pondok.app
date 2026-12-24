<?php

namespace App\Filament\Resources\PencucianKendaraans\Pages;

use App\Filament\Resources\PencucianKendaraans\PencucianKendaraanResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePencucianKendaraan extends CreateRecord
{
    protected static string $resource = PencucianKendaraanResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}