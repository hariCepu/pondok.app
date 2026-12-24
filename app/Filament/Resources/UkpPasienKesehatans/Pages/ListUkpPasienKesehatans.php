<?php

namespace App\Filament\Resources\UkpPasienKesehatans\Pages;

use App\Filament\Resources\UkpPasienKesehatans\UkpPasienKesehatanResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListUkpPasienKesehatans extends ListRecords
{
    protected static string $resource = UkpPasienKesehatanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
