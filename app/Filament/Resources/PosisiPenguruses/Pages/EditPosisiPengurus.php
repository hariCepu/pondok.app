<?php

namespace App\Filament\Resources\PosisiPenguruses\Pages;

use App\Filament\Resources\PosisiPenguruses\PosisiPengurusResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditPosisiPengurus extends EditRecord
{
    protected static string $resource = PosisiPengurusResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}