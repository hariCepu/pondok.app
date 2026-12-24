<?php

namespace App\Filament\Resources\PemakaianKendaraans\Pages;

use App\Filament\Resources\PemakaianKendaraans\PemakaianKendaraanResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPemakaianKendaraans extends ListRecords
{
    protected static string $resource = PemakaianKendaraanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}