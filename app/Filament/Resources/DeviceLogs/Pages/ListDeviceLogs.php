<?php

namespace App\Filament\Resources\DeviceLogs\Pages;

use App\Filament\Resources\DeviceLogs\DeviceLogResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDeviceLogs extends ListRecords
{
    protected static string $resource = DeviceLogResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
