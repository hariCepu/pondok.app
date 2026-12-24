<?php

namespace App\Filament\Resources\PertamananKasKecils\Pages;

use App\Filament\Resources\PertamananKasKecils\PertamananKasKecilResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePertamananKasKecil extends CreateRecord
{
    protected static string $resource = PertamananKasKecilResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
