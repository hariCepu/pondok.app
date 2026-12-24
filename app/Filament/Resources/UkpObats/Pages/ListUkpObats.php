<?php

namespace App\Filament\Resources\UkpObats\Pages;

use App\Filament\Resources\UkpObats\UkpObatResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListUkpObats extends ListRecords
{
    protected static string $resource = UkpObatResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
