<?php

namespace App\Filament\Resources\UkpObatMasuks\Pages;

use App\Filament\Resources\UkpObatMasuks\UkpObatMasukResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditUkpObatMasuk extends EditRecord
{
    protected static string $resource = UkpObatMasukResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}