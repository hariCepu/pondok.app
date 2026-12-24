<?php

namespace App\Filament\Resources\JadwalMakans\Pages;

use App\Filament\Resources\JadwalMakans\JadwalMakanResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditJadwalMakan extends EditRecord
{
    protected static string $resource = JadwalMakanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
