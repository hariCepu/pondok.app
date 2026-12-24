<?php

namespace App\Filament\Resources\UkpRawatJalans\Pages;

use App\Filament\Resources\UkpRawatJalans\UkpRawatJalanResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditUkpRawatJalan extends EditRecord
{
    protected static string $resource = UkpRawatJalanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}