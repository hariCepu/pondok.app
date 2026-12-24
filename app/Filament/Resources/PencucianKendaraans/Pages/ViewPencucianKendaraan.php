<?php

namespace App\Filament\Resources\PencucianKendaraans\Pages;

use App\Filament\Resources\PencucianKendaraans\PencucianKendaraanResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewPencucianKendaraan extends ViewRecord
{
    protected static string $resource = PencucianKendaraanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}