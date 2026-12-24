<?php

namespace App\Filament\Resources\UkpPemeriksaans\Pages;

use App\Filament\Resources\UkpPemeriksaans\UkpPemeriksaanResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewUkpPemeriksaan extends ViewRecord
{
    protected static string $resource = UkpPemeriksaanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
