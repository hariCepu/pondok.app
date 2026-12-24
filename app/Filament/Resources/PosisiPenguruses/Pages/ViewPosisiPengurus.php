<?php

namespace App\Filament\Resources\PosisiPenguruses\Pages;

use App\Filament\Resources\PosisiPenguruses\PosisiPengurusResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewPosisiPengurus extends ViewRecord
{
    protected static string $resource = PosisiPengurusResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}