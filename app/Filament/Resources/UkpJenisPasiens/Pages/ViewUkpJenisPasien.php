<?php

namespace App\Filament\Resources\UkpJenisPasiens\Pages;

use App\Filament\Resources\UkpJenisPasiens\UkpJenisPasienResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewUkpJenisPasien extends ViewRecord
{
    protected static string $resource = UkpJenisPasienResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}