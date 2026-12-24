<?php

namespace App\Filament\Resources\UkpJenisPasiens\Pages;

use App\Filament\Resources\UkpJenisPasiens\UkpJenisPasienResource;
use Filament\Resources\Pages\CreateRecord;

class CreateUkpJenisPasien extends CreateRecord
{
    protected static string $resource = UkpJenisPasienResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}