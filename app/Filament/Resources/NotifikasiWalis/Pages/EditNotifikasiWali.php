<?php

namespace App\Filament\Resources\NotifikasiWalis\Pages;

use App\Filament\Resources\NotifikasiWalis\NotifikasiWaliResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditNotifikasiWali extends EditRecord
{
    protected static string $resource = NotifikasiWaliResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
