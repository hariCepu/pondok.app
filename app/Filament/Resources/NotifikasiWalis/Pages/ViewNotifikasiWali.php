<?php

namespace App\Filament\Resources\NotifikasiWalis\Pages;

use App\Filament\Resources\NotifikasiWalis\NotifikasiWaliResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewNotifikasiWali extends ViewRecord
{
    protected static string $resource = NotifikasiWaliResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
