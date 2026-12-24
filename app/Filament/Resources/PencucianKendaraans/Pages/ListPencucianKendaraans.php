<?php

namespace App\Filament\Resources\PencucianKendaraans\Pages;

use App\Filament\Resources\PencucianKendaraans\PencucianKendaraanResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPencucianKendaraans extends ListRecords
{
    protected static string $resource = PencucianKendaraanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}