<?php

namespace App\Filament\Resources\UkpEventKesehatans\Pages;

use App\Filament\Resources\UkpEventKesehatans\UkpEventKesehatanResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditUkpEventKesehatan extends EditRecord
{
    protected static string $resource = UkpEventKesehatanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = auth()->id();

        return $data;
    }
}
