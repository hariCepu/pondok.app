<?php

namespace App\Filament\Resources\RfidScans\Pages;

use App\Filament\Resources\RfidScans\RfidScanResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRfidScans extends ListRecords
{
    protected static string $resource = RfidScanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
