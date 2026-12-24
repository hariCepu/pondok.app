<?php

namespace App\Filament\Resources\JadwalMakans\Pages;

use App\Filament\Resources\JadwalMakans\JadwalMakanResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewJadwalMakan extends ViewRecord
{
    protected static string $resource = JadwalMakanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
