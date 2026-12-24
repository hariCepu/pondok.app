<?php

namespace App\Filament\Resources\PosisiGurus\Pages;

use App\Filament\Resources\PosisiGurus\PosisiGuruResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditPosisiGuru extends EditRecord
{
    protected static string $resource = PosisiGuruResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}