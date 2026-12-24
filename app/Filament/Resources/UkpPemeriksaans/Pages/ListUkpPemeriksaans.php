<?php

namespace App\Filament\Resources\UkpPemeriksaans\Pages;

use App\Filament\Resources\UkpPemeriksaans\UkpPemeriksaanResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListUkpPemeriksaans extends ListRecords
{
    protected static string $resource = UkpPemeriksaanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
