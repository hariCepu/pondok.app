<?php

namespace App\Filament\Resources\UkpUnits\Pages;

use App\Filament\Resources\UkpUnits\UkpUnitResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListUkpUnits extends ListRecords
{
    protected static string $resource = UkpUnitResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}