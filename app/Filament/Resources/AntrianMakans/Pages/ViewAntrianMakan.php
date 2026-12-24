<?php

namespace App\Filament\Resources\AntrianMakans\Pages;

use App\Filament\Resources\AntrianMakans\AntrianMakanResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewAntrianMakan extends ViewRecord
{
    protected static string $resource = AntrianMakanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
