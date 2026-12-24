<?php

namespace App\Filament\Resources\KlasifikasiSantris\Pages;

use App\Filament\Resources\KlasifikasiSantris\KlasifikasiSantriResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditKlasifikasiSantri extends EditRecord
{
    protected static string $resource = KlasifikasiSantriResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}