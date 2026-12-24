<?php

namespace App\Filament\Resources\JenisPerbaikans\Pages;

use App\Filament\Resources\JenisPerbaikans\JenisPerbaikanResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewJenisPerbaikan extends ViewRecord
{
    protected static string $resource = JenisPerbaikanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}