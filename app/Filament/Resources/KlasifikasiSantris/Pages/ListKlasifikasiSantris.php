<?php

namespace App\Filament\Resources\KlasifikasiSantris\Pages;

use App\Filament\Resources\KlasifikasiSantris\KlasifikasiSantriResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListKlasifikasiSantris extends ListRecords
{
    protected static string $resource = KlasifikasiSantriResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}