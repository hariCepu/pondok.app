<?php

namespace App\Filament\Resources\UkpKasKecils\Pages;

use App\Filament\Resources\UkpKasKecils\UkpKasKecilResource;
use Filament\Resources\Pages\CreateRecord;

class CreateUkpKasKecil extends CreateRecord
{
    protected static string $resource = UkpKasKecilResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = auth()->id();
        $data['nominal'] = (float) ($data['nominal'] ?? 0);

        return $data;
    }
}