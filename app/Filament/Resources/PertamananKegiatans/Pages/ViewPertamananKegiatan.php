<?php

namespace App\Filament\Resources\PertamananKegiatans\Pages;

use App\Filament\Resources\PertamananKegiatans\PertamananKegiatanResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewPertamananKegiatan extends ViewRecord
{
    protected static string $resource = PertamananKegiatanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
