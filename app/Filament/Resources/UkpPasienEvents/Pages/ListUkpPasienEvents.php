<?php

namespace App\Filament\Resources\UkpPasienEvents\Pages;

use App\Filament\Resources\UkpPasienEvents\UkpPasienEventResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListUkpPasienEvents extends ListRecords
{
    protected static string $resource = UkpPasienEventResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}