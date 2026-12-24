<?php

namespace App\Filament\Resources\UkpJenisPasiens\Pages;

use App\Filament\Resources\UkpJenisPasiens\UkpJenisPasienResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListUkpJenisPasiens extends ListRecords
{
    protected static string $resource = UkpJenisPasienResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}