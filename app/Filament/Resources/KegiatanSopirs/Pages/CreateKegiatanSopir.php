<?php

namespace App\Filament\Resources\KegiatanSopirs\Pages;

use App\Filament\Resources\KegiatanSopirs\KegiatanSopirResource;
use Filament\Resources\Pages\CreateRecord;

class CreateKegiatanSopir extends CreateRecord
{
    protected static string $resource = KegiatanSopirResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}