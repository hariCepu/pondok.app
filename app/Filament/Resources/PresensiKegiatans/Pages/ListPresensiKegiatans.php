<?php

namespace App\Filament\Resources\PresensiKegiatans\Pages;

use App\Filament\Resources\PresensiKegiatans\PresensiKegiatanResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPresensiKegiatans extends ListRecords
{
    protected static string $resource = PresensiKegiatanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
