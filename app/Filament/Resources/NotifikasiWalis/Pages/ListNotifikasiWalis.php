<?php

namespace App\Filament\Resources\NotifikasiWalis\Pages;

use App\Filament\Resources\NotifikasiWalis\NotifikasiWaliResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListNotifikasiWalis extends ListRecords
{
    protected static string $resource = NotifikasiWaliResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
