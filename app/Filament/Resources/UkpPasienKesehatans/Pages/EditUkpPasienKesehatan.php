<?php

namespace App\Filament\Resources\UkpPasienKesehatans\Pages;

use App\Filament\Resources\UkpPasienKesehatans\UkpPasienKesehatanResource;
use App\Models\Guru;
use App\Models\Santri;
use App\Models\Tamu;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditUkpPasienKesehatan extends EditRecord
{
    protected static string $resource = UkpPasienKesehatanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = auth()->id();

        if (($data['pasien_type'] ?? '') === 'santri' && ! empty($data['santri_id'])) {
            $nama = Santri::find($data['santri_id'])?->nama;
            $data['nama_lengkap'] = $data['nama_lengkap'] ?? $nama;
        } elseif (($data['pasien_type'] ?? '') === 'guru' && ! empty($data['guru_id'])) {
            $nama = Guru::find($data['guru_id'])?->nama;
            $data['nama_lengkap'] = $data['nama_lengkap'] ?? $nama;
        } elseif (($data['pasien_type'] ?? '') === 'tamu' && ! empty($data['tamu_id'])) {
            $nama = Tamu::find($data['tamu_id'])?->nama_tamu;
            $data['nama_lengkap'] = $data['nama_lengkap'] ?? $nama;
        }

        return $data;
    }
}
