<?php

namespace App\Filament\Resources\UkpKamars\Pages;

use App\Filament\Resources\UkpKamars\UkpKamarResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListUkpKamars extends ListRecords
{
    protected static string $resource = UkpKamarResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}