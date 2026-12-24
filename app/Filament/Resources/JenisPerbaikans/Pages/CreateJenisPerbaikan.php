<?php

namespace App\Filament\Resources\JenisPerbaikans\Pages;

use App\Filament\Resources\JenisPerbaikans\JenisPerbaikanResource;
use Filament\Resources\Pages\CreateRecord;

class CreateJenisPerbaikan extends CreateRecord
{
    protected static string $resource = JenisPerbaikanResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}