<?php

namespace App\Filament\Resources\KamarSantris\Pages;

use App\Filament\Resources\KamarSantris\KamarSantriResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListKamarSantris extends ListRecords
{
    protected static string $resource = KamarSantriResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
