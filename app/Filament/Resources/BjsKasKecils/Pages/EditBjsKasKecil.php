<?php

namespace App\Filament\Resources\BjsKasKecils\Pages;

use App\Filament\Resources\BjsKasKecils\BjsKasKecilResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditBjsKasKecil extends EditRecord
{
    protected static string $resource = BjsKasKecilResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}