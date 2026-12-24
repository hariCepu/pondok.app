<?php

namespace App\Filament\Resources\ProgressPengajians\Pages;

use App\Filament\Resources\ProgressPengajians\ProgressPengajianResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListProgressPengajians extends ListRecords
{
    protected static string $resource = ProgressPengajianResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
