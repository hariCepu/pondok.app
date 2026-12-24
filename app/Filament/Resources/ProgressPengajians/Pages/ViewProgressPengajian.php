<?php

namespace App\Filament\Resources\ProgressPengajians\Pages;

use App\Filament\Resources\ProgressPengajians\ProgressPengajianResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewProgressPengajian extends ViewRecord
{
    protected static string $resource = ProgressPengajianResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
