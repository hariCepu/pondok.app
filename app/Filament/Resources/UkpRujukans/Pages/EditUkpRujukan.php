<?php

namespace App\Filament\Resources\UkpRujukans\Pages;

use App\Filament\Resources\UkpRujukans\UkpRujukanResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditUkpRujukan extends EditRecord
{
    protected static string $resource = UkpRujukanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}