<?php

namespace App\Filament\Resources\UkpRawatJalans\Pages;

use App\Filament\Resources\UkpRawatJalans\UkpRawatJalanResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewUkpRawatJalan extends ViewRecord
{
    protected static string $resource = UkpRawatJalanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}