<?php

namespace App\Filament\Resources\UkpKasKecils\Pages;

use App\Filament\Resources\UkpKasKecils\UkpKasKecilResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditUkpKasKecil extends EditRecord
{
    protected static string $resource = UkpKasKecilResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['nominal'] = (float) ($data['nominal'] ?? 0);

        return $data;
    }
}