<?php

namespace App\Filament\Resources\Pembinaans\Pages;

use App\Filament\Resources\Pembinaans\PembinaanResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewPembinaan extends ViewRecord
{
    protected static string $resource = PembinaanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
