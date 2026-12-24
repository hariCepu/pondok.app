<?php

namespace App\Filament\Resources\PosisiPenguruses\Pages;

use App\Filament\Resources\PosisiPenguruses\PosisiPengurusResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePosisiPengurus extends CreateRecord
{
    protected static string $resource = PosisiPengurusResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}