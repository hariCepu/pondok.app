<?php

namespace App\Filament\Resources\StatusKamars\Pages;

use App\Filament\Resources\StatusKamars\StatusKamarResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditStatusKamar extends EditRecord
{
    protected static string $resource = StatusKamarResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
