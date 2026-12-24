<?php

namespace App\Filament\Resources\AturanKafarahs\Pages;

use App\Filament\Resources\AturanKafarahs\AturanKafarahResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAturanKafarahs extends ListRecords
{
    protected static string $resource = AturanKafarahResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
