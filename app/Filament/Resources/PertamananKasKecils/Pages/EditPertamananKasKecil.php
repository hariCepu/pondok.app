<?php

namespace App\Filament\Resources\PertamananKasKecils\Pages;

use App\Filament\Resources\PertamananKasKecils\PertamananKasKecilResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditPertamananKasKecil extends EditRecord
{
    protected static string $resource = PertamananKasKecilResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
