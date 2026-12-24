<?php

namespace App\Filament\Resources\UkpEventKesehatans\Pages;

use App\Filament\Resources\UkpEventKesehatans\UkpEventKesehatanResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListUkpEventKesehatans extends ListRecords
{
    protected static string $resource = UkpEventKesehatanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
