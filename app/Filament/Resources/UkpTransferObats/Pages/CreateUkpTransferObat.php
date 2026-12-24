<?php

namespace App\Filament\Resources\UkpTransferObats\Pages;

use App\Filament\Resources\UkpTransferObats\UkpTransferObatResource;
use App\Services\UkpFarmasiService;
use Filament\Resources\Pages\CreateRecord;

class CreateUkpTransferObat extends CreateRecord
{
    protected static string $resource = UkpTransferObatResource::class;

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

        $service->transferStok(
            obatId: $this->record->obat_id,
            dariUnitId: $this->record->dari_unit_id,
            keUnitId: $this->record->ke_unit_id,
            jumlah: (float) $this->record->jumlah,
            referensi: 'TransferObat#' . $this->record->id,
            keterangan: $this->record->keterangan,
            user: auth()->user(),
        );
    }
}
