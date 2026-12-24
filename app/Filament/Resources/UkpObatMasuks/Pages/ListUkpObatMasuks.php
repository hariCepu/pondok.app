<?php

namespace App\Filament\Resources\UkpObatMasuks\Pages;

use App\Filament\Resources\UkpObatMasuks\UkpObatMasukResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListUkpObatMasuks extends ListRecords
{
    protected static string $resource = UkpObatMasukResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}