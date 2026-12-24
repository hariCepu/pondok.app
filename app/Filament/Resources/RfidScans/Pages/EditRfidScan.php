<?php

namespace App\Filament\Resources\RfidScans\Pages;

use App\Filament\Resources\RfidScans\RfidScanResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditRfidScan extends EditRecord
{
    protected static string $resource = RfidScanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
