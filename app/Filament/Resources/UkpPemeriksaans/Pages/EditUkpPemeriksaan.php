<?php

namespace App\Filament\Resources\UkpPemeriksaans\Pages;

use App\Filament\Resources\UkpPemeriksaans\UkpPemeriksaanResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditUkpPemeriksaan extends EditRecord
{
    protected static string $resource = UkpPemeriksaanResource::class;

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
