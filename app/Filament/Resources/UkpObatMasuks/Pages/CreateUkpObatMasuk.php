<?php

namespace App\Filament\Resources\UkpObatMasuks\Pages;

use App\Filament\Resources\UkpObatMasuks\UkpObatMasukResource;
use App\Services\UkpFarmasiService;
use Filament\Resources\Pages\CreateRecord;

class CreateUkpObatMasuk extends CreateRecord
{
    protected static string $resource = UkpObatMasukResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = auth()->id();

        return $data;
    }

    protected function afterCreate(): void
    {
        $service = app(UkpFarmasiService::class);

        $service->obatMasuk(
            obatId: $this->record->obat_id,
            jumlah: (float) $this->record->jumlah,
            sumber: $this->record->sumber ?? 'obat_masuk',
            referensi: 'ObatMasuk#' . $this->record->id,
            keterangan: $this->record->keterangan,
            user: auth()->user(),
        );
    }
}
