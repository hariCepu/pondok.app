<?php

namespace App\Filament\Resources\RfidScans\Pages;

use App\Filament\Resources\RfidScans\RfidScanResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewRfidScan extends ViewRecord
{
    protected static string $resource = RfidScanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
