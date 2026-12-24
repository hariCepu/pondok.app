<?php

namespace App\Filament\Resources\UkpObats\Pages;

use App\Filament\Resources\UkpObats\UkpObatResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewUkpObat extends ViewRecord
{
    protected static string $resource = UkpObatResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
