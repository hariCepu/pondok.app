<?php

namespace App\Filament\Resources\PertamananLokasis\Pages;

use App\Filament\Resources\PertamananLokasis\PertamananLokasiResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewPertamananLokasi extends ViewRecord
{
    protected static string $resource = PertamananLokasiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
