<?php

namespace App\Filament\Resources\Perbengkelans\Pages;

use App\Filament\Resources\Perbengkelans\PerbengkelanResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewPerbengkelan extends ViewRecord
{
    protected static string $resource = PerbengkelanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}