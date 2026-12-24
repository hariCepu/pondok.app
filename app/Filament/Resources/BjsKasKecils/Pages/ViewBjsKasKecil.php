<?php

namespace App\Filament\Resources\BjsKasKecils\Pages;

use App\Filament\Resources\BjsKasKecils\BjsKasKecilResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewBjsKasKecil extends ViewRecord
{
    protected static string $resource = BjsKasKecilResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}