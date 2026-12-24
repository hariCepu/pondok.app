<?php

namespace App\Filament\Resources\DeviceLogs\Pages;

use App\Filament\Resources\DeviceLogs\DeviceLogResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditDeviceLog extends EditRecord
{
    protected static string $resource = DeviceLogResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
