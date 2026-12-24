<?php

namespace App\Filament\Resources\UkpPasienKesehatans\Pages;

use App\Filament\Resources\UkpPasienKesehatans\UkpPasienKesehatanResource;
use App\Models\Guru;
use App\Models\Santri;
use App\Models\Tamu;
use Filament\Resources\Pages\CreateRecord;

class CreateUkpPasienKesehatan extends CreateRecord
{
    protected static string $resource = UkpPasienKesehatanResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    /**
     * Isi otomatis nama & jenis kelamin dari sumber master,
     * hanya jika isian manual masih kosong (bisa diganti sendiri).
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (($data['pasien_type'] ?? '') === 'santri' && ! empty($data['santri_id'])) {
            $s = Santri::find($data['santri_id']);
            if ($s) {
                $data['nama_lengkap'] = $data['nama_lengkap'] ?? $s->nama;
                $data['jenis_kelamin'] = $data['jenis_kelamin'] ?? $s->jenis_kelamin;
            }
        } elseif (($data['pasien_type'] ?? '') === 'guru' && ! empty($data['guru_id'])) {
            $g = Guru::find($data['guru_id']);
            if ($g) {
                $data['nama_lengkap'] = $data['nama_lengkap'] ?? $g->nama;
                $data['jenis_kelamin'] = $data['jenis_kelamin'] ?? $g->jenis_kelamin;
            }
        } elseif (($data['pasien_type'] ?? '') === 'tamu' && ! empty($data['tamu_id'])) {
            $t = Tamu::find($data['tamu_id']);
            if ($t) {
                $data['nama_lengkap'] = $data['nama_lengkap'] ?? $t->nama_tamu;
                $data['jenis_kelamin'] = $data['jenis_kelamin'] ?? $t->jenis_kelamin;
            }
        }

        $data['created_by'] = auth()->id();

        return $data;
    }
}
