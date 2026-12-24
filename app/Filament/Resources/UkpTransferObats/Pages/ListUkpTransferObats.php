<?php

namespace App\Filament\Resources\UkpTransferObats\Pages;

use App\Filament\Resources\UkpTransferObats\UkpTransferObatResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListUkpTransferObats extends ListRecords
{
    protected static string $resource = UkpTransferObatResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
