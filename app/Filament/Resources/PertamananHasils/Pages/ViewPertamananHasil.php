<?php

namespace App\Filament\Resources\PertamananHasils\Pages;

use App\Filament\Resources\PertamananHasils\PertamananHasilResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewPertamananHasil extends ViewRecord
{
    protected static string $resource = PertamananHasilResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
