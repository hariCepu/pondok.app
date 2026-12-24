<?php

namespace App\Filament\Resources\UkpObatMasuks\Pages;

use App\Filament\Resources\UkpObatMasuks\UkpObatMasukResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewUkpObatMasuk extends ViewRecord
{
    protected static string $resource = UkpObatMasukResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}