<?php

namespace App\Filament\Resources\UkpRujukans\Pages;

use App\Filament\Resources\UkpRujukans\UkpRujukanResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListUkpRujukans extends ListRecords
{
    protected static string $resource = UkpRujukanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}