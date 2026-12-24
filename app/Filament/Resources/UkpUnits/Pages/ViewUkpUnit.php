<?php

namespace App\Filament\Resources\UkpUnits\Pages;

use App\Filament\Resources\UkpUnits\UkpUnitResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewUkpUnit extends ViewRecord
{
    protected static string $resource = UkpUnitResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}