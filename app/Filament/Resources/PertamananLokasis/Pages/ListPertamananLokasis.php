<?php

namespace App\Filament\Resources\PertamananLokasis\Pages;

use App\Filament\Resources\PertamananLokasis\PertamananLokasiResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPertamananLokasis extends ListRecords
{
    protected static string $resource = PertamananLokasiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
