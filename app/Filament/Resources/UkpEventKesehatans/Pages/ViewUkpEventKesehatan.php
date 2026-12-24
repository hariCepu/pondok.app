<?php

namespace App\Filament\Resources\UkpEventKesehatans\Pages;

use App\Filament\Resources\UkpEventKesehatans\UkpEventKesehatanResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewUkpEventKesehatan extends ViewRecord
{
    protected static string $resource = UkpEventKesehatanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
