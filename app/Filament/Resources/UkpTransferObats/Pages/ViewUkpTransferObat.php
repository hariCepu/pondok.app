<?php

namespace App\Filament\Resources\UkpTransferObats\Pages;

use App\Filament\Resources\UkpTransferObats\UkpTransferObatResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewUkpTransferObat extends ViewRecord
{
    protected static string $resource = UkpTransferObatResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
