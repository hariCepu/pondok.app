<?php

namespace App\Filament\Resources\Pelajars\Pages;

use App\Filament\Resources\Pelajars\PelajarResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewPelajar extends ViewRecord
{
    protected static string $resource = PelajarResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
