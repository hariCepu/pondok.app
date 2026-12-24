<?php

namespace App\Filament\Resources\PosisiGurus\Pages;

use App\Filament\Resources\PosisiGurus\PosisiGuruResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePosisiGuru extends CreateRecord
{
    protected static string $resource = PosisiGuruResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}