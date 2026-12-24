<?php

namespace App\Filament\Resources\PertamananKasKecils\Pages;

use App\Filament\Resources\PertamananKasKecils\PertamananKasKecilResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewPertamananKasKecil extends ViewRecord
{
    protected static string $resource = PertamananKasKecilResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
