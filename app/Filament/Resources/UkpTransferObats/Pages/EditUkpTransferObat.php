<?php

namespace App\Filament\Resources\UkpTransferObats\Pages;

use App\Filament\Resources\UkpTransferObats\UkpTransferObatResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditUkpTransferObat extends EditRecord
{
    protected static string $resource = UkpTransferObatResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
