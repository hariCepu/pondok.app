<?php

namespace App\Filament\Resources\JadwalKegiatans\Pages;

use App\Filament\Resources\JadwalKegiatans\JadwalKegiatanResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditJadwalKegiatan extends EditRecord
{
    protected static string $resource = JadwalKegiatanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
