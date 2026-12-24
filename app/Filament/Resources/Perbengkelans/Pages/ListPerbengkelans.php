<?php

namespace App\Filament\Resources\Perbengkelans\Pages;

use App\Filament\Resources\Perbengkelans\PerbengkelanResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPerbengkelans extends ListRecords
{
    protected static string $resource = PerbengkelanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}