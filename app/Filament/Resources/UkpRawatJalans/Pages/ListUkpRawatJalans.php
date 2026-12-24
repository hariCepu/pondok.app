<?php

namespace App\Filament\Resources\UkpRawatJalans\Pages;

use App\Filament\Resources\UkpRawatJalans\UkpRawatJalanResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListUkpRawatJalans extends ListRecords
{
    protected static string $resource = UkpRawatJalanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}