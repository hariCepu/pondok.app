<?php

namespace App\Filament\Resources\PosisiPenguruses\Pages;

use App\Filament\Resources\PosisiPenguruses\PosisiPengurusResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPosisiPenguruses extends ListRecords
{
    protected static string $resource = PosisiPengurusResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}