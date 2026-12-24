<?php

namespace App\Filament\Resources\KegiatanSopirs\Pages;

use App\Filament\Resources\KegiatanSopirs\KegiatanSopirResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListKegiatanSopirs extends ListRecords
{
    protected static string $resource = KegiatanSopirResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}