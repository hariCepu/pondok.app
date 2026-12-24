<?php

namespace App\Filament\Resources\UkpPasienKesehatans\Pages;

use App\Filament\Resources\UkpPasienKesehatans\UkpPasienKesehatanResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewUkpPasienKesehatan extends ViewRecord
{
    protected static string $resource = UkpPasienKesehatanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
