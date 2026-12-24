<?php

namespace App\Filament\Resources\KategoriTamus\Pages;

use App\Filament\Resources\KategoriTamus\KategoriTamuResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewKategoriTamu extends ViewRecord
{
    protected static string $resource = KategoriTamuResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
