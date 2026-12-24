<?php

namespace App\Filament\Resources\UkpMonitoringInaps\Pages;

use App\Filament\Resources\UkpMonitoringInaps\UkpMonitoringInapResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditUkpMonitoringInap extends EditRecord
{
    protected static string $resource = UkpMonitoringInapResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}