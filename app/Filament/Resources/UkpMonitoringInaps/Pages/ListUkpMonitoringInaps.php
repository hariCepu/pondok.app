<?php

namespace App\Filament\Resources\UkpMonitoringInaps\Pages;

use App\Filament\Resources\UkpMonitoringInaps\UkpMonitoringInapResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListUkpMonitoringInaps extends ListRecords
{
    protected static string $resource = UkpMonitoringInapResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}