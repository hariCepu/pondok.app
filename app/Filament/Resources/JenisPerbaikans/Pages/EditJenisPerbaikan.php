<?php

namespace App\Filament\Resources\JenisPerbaikans\Pages;

use App\Filament\Resources\JenisPerbaikans\JenisPerbaikanResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditJenisPerbaikan extends EditRecord
{
    protected static string $resource = JenisPerbaikanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}