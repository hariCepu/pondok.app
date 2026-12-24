<?php

namespace App\Filament\Resources\PemakaianKendaraans\Pages;

use App\Filament\Resources\PemakaianKendaraans\PemakaianKendaraanResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditPemakaianKendaraan extends EditRecord
{
    protected static string $resource = PemakaianKendaraanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}