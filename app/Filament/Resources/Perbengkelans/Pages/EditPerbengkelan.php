<?php

namespace App\Filament\Resources\Perbengkelans\Pages;

use App\Filament\Resources\Perbengkelans\PerbengkelanResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditPerbengkelan extends EditRecord
{
    protected static string $resource = PerbengkelanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}