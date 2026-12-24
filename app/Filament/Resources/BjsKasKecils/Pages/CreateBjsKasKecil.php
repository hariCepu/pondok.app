<?php

namespace App\Filament\Resources\BjsKasKecils\Pages;

use App\Filament\Resources\BjsKasKecils\BjsKasKecilResource;
use Filament\Resources\Pages\CreateRecord;

class CreateBjsKasKecil extends CreateRecord
{
    protected static string $resource = BjsKasKecilResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}