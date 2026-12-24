<?php

namespace App\Filament\Resources\Perbengkelans\Pages;

use App\Filament\Resources\Perbengkelans\PerbengkelanResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePerbengkelan extends CreateRecord
{
    protected static string $resource = PerbengkelanResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}