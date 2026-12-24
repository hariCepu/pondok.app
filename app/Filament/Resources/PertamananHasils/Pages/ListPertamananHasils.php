<?php

namespace App\Filament\Resources\PertamananHasils\Pages;

use App\Filament\Resources\PertamananHasils\PertamananHasilResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPertamananHasils extends ListRecords
{
    protected static string $resource = PertamananHasilResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
