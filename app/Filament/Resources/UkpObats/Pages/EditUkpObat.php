<?php

namespace App\Filament\Resources\UkpObats\Pages;

use App\Filament\Resources\UkpObats\UkpObatResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditUkpObat extends EditRecord
{
    protected static string $resource = UkpObatResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = auth()->id();

        // Cegah perubahan stok manual di form (harus via stock movement).
        $data['stok'] = $this->record->stok;

        return $data;
    }
}
