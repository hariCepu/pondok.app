<?php

namespace App\Filament\Resources\UkpKasKecils\Pages;

use App\Filament\Resources\UkpKasKecils\UkpKasKecilResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewUkpKasKecil extends ViewRecord
{
    protected static string $resource = UkpKasKecilResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}