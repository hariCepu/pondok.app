<?php

namespace App\Filament\Resources\UkpEventKesehatans\Pages;

use App\Filament\Resources\UkpEventKesehatans\UkpEventKesehatanResource;
use Filament\Resources\Pages\CreateRecord;

class CreateUkpEventKesehatan extends CreateRecord
{
    protected static string $resource = UkpEventKesehatanResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = auth()->id();

        return $data;
    }
}
