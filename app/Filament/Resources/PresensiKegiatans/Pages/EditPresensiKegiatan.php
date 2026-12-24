<?php

namespace App\Filament\Resources\PresensiKegiatans\Pages;

use App\Filament\Resources\PresensiKegiatans\PresensiKegiatanResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditPresensiKegiatan extends EditRecord
{
    protected static string $resource = PresensiKegiatanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
