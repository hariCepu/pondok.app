<?php

namespace App\Filament\Resources\KategoriTamus\Pages;

use App\Filament\Resources\KategoriTamus\KategoriTamuResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListKategoriTamus extends ListRecords
{
    protected static string $resource = KategoriTamuResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
