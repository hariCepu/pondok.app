<?php

namespace App\Filament\Resources\KegiatanSopirs\Pages;

use App\Filament\Resources\KegiatanSopirs\KegiatanSopirResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewKegiatanSopir extends ViewRecord
{
    protected static string $resource = KegiatanSopirResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}