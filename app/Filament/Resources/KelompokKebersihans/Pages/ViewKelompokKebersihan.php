<?php

namespace App\Filament\Resources\KelompokKebersihans\Pages;

use App\Filament\Resources\KelompokKebersihans\KelompokKebersihanResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewKelompokKebersihan extends ViewRecord
{
    protected static string $resource = KelompokKebersihanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
