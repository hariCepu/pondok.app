<?php

namespace App\Filament\Resources\AntrianMakans\Pages;

use App\Filament\Resources\AntrianMakans\AntrianMakanResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditAntrianMakan extends EditRecord
{
    protected static string $resource = AntrianMakanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
