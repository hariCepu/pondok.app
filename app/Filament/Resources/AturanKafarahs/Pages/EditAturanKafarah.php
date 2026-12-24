<?php

namespace App\Filament\Resources\AturanKafarahs\Pages;

use App\Filament\Resources\AturanKafarahs\AturanKafarahResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditAturanKafarah extends EditRecord
{
    protected static string $resource = AturanKafarahResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
