<?php

namespace App\Filament\Resources\PosisiGurus\Pages;

use App\Filament\Resources\PosisiGurus\PosisiGuruResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewPosisiGuru extends ViewRecord
{
    protected static string $resource = PosisiGuruResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}