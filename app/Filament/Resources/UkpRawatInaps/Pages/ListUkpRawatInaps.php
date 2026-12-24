<?php

namespace App\Filament\Resources\UkpRawatInaps\Pages;

use App\Filament\Resources\UkpRawatInaps\UkpRawatInapResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListUkpRawatInaps extends ListRecords
{
    protected static string $resource = UkpRawatInapResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
