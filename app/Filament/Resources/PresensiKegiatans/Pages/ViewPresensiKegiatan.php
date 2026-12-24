<?php

namespace App\Filament\Resources\PresensiKegiatans\Pages;

use App\Filament\Resources\PresensiKegiatans\PresensiKegiatanResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewPresensiKegiatan extends ViewRecord
{
    protected static string $resource = PresensiKegiatanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
