<?php

namespace App\Filament\Resources\KelompokKebersihans\Pages;

use App\Filament\Resources\KelompokKebersihans\KelompokKebersihanResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListKelompokKebersihans extends ListRecords
{
    protected static string $resource = KelompokKebersihanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
