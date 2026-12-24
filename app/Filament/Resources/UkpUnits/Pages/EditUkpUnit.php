<?php

namespace App\Filament\Resources\UkpUnits\Pages;

use App\Filament\Resources\UkpUnits\UkpUnitResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditUkpUnit extends EditRecord
{
    protected static string $resource = UkpUnitResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}