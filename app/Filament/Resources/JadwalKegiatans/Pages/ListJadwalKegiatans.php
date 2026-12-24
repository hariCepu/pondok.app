<?php

namespace App\Filament\Resources\JadwalKegiatans\Pages;

use App\Filament\Resources\JadwalKegiatans\JadwalKegiatanResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListJadwalKegiatans extends ListRecords
{
    protected static string $resource = JadwalKegiatanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
