<?php

namespace App\Filament\Resources\UkpRujukans\Pages;

use App\Filament\Resources\UkpRujukans\UkpRujukanResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewUkpRujukan extends ViewRecord
{
    protected static string $resource = UkpRujukanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}