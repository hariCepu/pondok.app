<?php

namespace App\Filament\Resources\UkpKamars\Pages;

use App\Filament\Resources\UkpKamars\UkpKamarResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditUkpKamar extends EditRecord
{
    protected static string $resource = UkpKamarResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}