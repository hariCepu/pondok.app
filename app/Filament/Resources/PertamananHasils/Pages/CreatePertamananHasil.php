<?php

namespace App\Filament\Resources\PertamananHasils\Pages;

use App\Filament\Resources\PertamananHasils\PertamananHasilResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePertamananHasil extends CreateRecord
{
    protected static string $resource = PertamananHasilResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
