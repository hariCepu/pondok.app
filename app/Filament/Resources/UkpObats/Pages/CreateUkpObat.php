<?php

namespace App\Filament\Resources\UkpObats\Pages;

use App\Filament\Resources\UkpObats\UkpObatResource;
use Filament\Resources\Pages\CreateRecord;

class CreateUkpObat extends CreateRecord
{
    protected static string $resource = UkpObatResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['stok'] = 0;
        $data['created_by'] = auth()->id();
        $data['updated_by'] = auth()->id();

        return $data;
    }
}
