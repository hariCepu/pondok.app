<?php

namespace App\Filament\Resources\AturanKafarahs\Pages;

use App\Filament\Resources\AturanKafarahs\AturanKafarahResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewAturanKafarah extends ViewRecord
{
    protected static string $resource = AturanKafarahResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
