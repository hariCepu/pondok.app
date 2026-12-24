<?php

namespace App\Filament\Resources\JadwalMakans\Pages;

use App\Filament\Resources\JadwalMakans\JadwalMakanResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListJadwalMakans extends ListRecords
{
    protected static string $resource = JadwalMakanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
