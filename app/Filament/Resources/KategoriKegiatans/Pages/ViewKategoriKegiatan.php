<?php

namespace App\Filament\Resources\KategoriKegiatans\Pages;

use App\Filament\Resources\KategoriKegiatans\KategoriKegiatanResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewKategoriKegiatan extends ViewRecord
{
    protected static string $resource = KategoriKegiatanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
