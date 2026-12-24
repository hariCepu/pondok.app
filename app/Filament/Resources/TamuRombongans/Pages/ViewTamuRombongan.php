<?php

namespace App\Filament\Resources\TamuRombongans\Pages;

use App\Filament\Resources\TamuRombongans\TamuRombonganResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewTamuRombongan extends ViewRecord
{
    protected static string $resource = TamuRombonganResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
