<?php

namespace App\Filament\Resources\UkpPemeriksaans\Pages;

use App\Filament\Resources\UkpPemeriksaans\UkpPemeriksaanResource;
use App\Models\UkpRawatJalan;
use Filament\Resources\Pages\CreateRecord;

class CreateUkpPemeriksaan extends CreateRecord
{
    protected static string $resource = UkpPemeriksaanResource::class;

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
        // Otomatis buat rawat jalan bila keputusan = rawat_jalan.
        if ($this->record?->keputusan === 'rawat_jalan') {
            UkpRawatJalan::create([
                'pemeriksaan_id' => $this->record->id,
                'pasien_kesehatan_id' => $this->record->pasien_kesehatan_id,
                'unit_ukp_id' => $this->record->unit_ukp_id,
                'tindakan' => $this->record->tindakan,
                'status' => 'proses',
                'petugas_id' => $this->record->petugas_id,
                'created_by' => auth()->id(),
            ]);
        }
    }
}
