<?php

namespace App\Filament\Resources\UkpPasienEvents\Pages;

use App\Filament\Resources\UkpPasienEvents\UkpPasienEventResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewUkpPasienEvent extends ViewRecord
{
    protected static string $resource = UkpPasienEventResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}