<?php

namespace App\Filament\Resources\UkpRawatInaps\Pages;

use App\Filament\Resources\UkpRawatInaps\UkpRawatInapResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewUkpRawatInap extends ViewRecord
{
    protected static string $resource = UkpRawatInapResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
