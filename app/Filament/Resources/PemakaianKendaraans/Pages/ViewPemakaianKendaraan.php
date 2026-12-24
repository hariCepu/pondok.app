<?php

namespace App\Filament\Resources\PemakaianKendaraans\Pages;

use App\Filament\Resources\PemakaianKendaraans\PemakaianKendaraanResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewPemakaianKendaraan extends ViewRecord
{
    protected static string $resource = PemakaianKendaraanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}