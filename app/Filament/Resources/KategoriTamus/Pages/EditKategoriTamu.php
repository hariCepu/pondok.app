<?php

namespace App\Filament\Resources\KategoriTamus\Pages;

use App\Filament\Resources\KategoriTamus\KategoriTamuResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditKategoriTamu extends EditRecord
{
    protected static string $resource = KategoriTamuResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
