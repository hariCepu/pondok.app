<?php

namespace App\Filament\Resources\PertamananHasils\Pages;

use App\Filament\Resources\PertamananHasils\PertamananHasilResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditPertamananHasil extends EditRecord
{
    protected static string $resource = PertamananHasilResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
