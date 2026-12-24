<?php

namespace App\Filament\Resources\UkpMonitoringInaps\Pages;

use App\Filament\Resources\UkpMonitoringInaps\UkpMonitoringInapResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewUkpMonitoringInap extends ViewRecord
{
    protected static string $resource = UkpMonitoringInapResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}