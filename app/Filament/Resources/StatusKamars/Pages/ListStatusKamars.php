<?php

namespace App\Filament\Resources\StatusKamars\Pages;

use App\Filament\Resources\StatusKamars\StatusKamarResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListStatusKamars extends ListRecords
{
    protected static string $resource = StatusKamarResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
