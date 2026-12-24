<?php

namespace App\Filament\Resources\KamarSantris\Pages;

use App\Filament\Resources\KamarSantris\KamarSantriResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditKamarSantri extends EditRecord
{
    protected static string $resource = KamarSantriResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
