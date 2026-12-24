<?php

namespace App\Filament\Resources\JadwalKegiatans\Pages;

use App\Filament\Resources\JadwalKegiatans\JadwalKegiatanResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewJadwalKegiatan extends ViewRecord
{
    protected static string $resource = JadwalKegiatanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
