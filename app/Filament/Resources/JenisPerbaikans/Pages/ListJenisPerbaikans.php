<?php

namespace App\Filament\Resources\JenisPerbaikans\Pages;

use App\Filament\Resources\JenisPerbaikans\JenisPerbaikanResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListJenisPerbaikans extends ListRecords
{
    protected static string $resource = JenisPerbaikanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}