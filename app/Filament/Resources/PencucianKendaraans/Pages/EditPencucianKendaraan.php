<?php

namespace App\Filament\Resources\PencucianKendaraans\Pages;

use App\Filament\Resources\PencucianKendaraans\PencucianKendaraanResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditPencucianKendaraan extends EditRecord
{
    protected static string $resource = PencucianKendaraanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}