<?php

namespace App\Filament\Resources\UkpPasienEvents\Pages;

use App\Filament\Resources\UkpPasienEvents\UkpPasienEventResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditUkpPasienEvent extends EditRecord
{
    protected static string $resource = UkpPasienEventResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}