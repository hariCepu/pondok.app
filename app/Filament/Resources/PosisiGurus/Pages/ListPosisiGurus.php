<?php

namespace App\Filament\Resources\PosisiGurus\Pages;

use App\Filament\Resources\PosisiGurus\PosisiGuruResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPosisiGurus extends ListRecords
{
    protected static string $resource = PosisiGuruResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}