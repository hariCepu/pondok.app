<?php

namespace App\Services;

use App\Models\NotifikasiWali;
use App\Models\Santri;
use App\Models\User;

/**
 * Notifikasi orang tua pada peristiwa kesehatan.
 * TIDAK otomatis -- hanya dibuat eksplisit oleh petugas/admin (ada approval).
 */
class UkpNotifikasiService
{
    /**
     * Kirim notifikasi ke wali santri (via user_santri).
     *
     * @param  string  $tipe  kesehatan_sakit|kesehatan_rawat_inap|kesehatan_rujukan|kesehatan_selesai
     */
    public function kirimKeWali(int $santriId, string $tipe, string $judul, ?string $pesan = null, ?array $data = null): int
    {
        $santri = Santri::with('users')->findOrFail($santriId);

        $dikirim = 0;
        foreach ($santri->users as $wali) {
            if (! $wali->isWali()) {
                continue;
            }

            NotifikasiWali::create([
                'user_id' => $wali->id,
                'santri_id' => $santri->id,
                'tipe' => $tipe,
                'judul' => $judul,
                'pesan' => $pesan,
                'data' => $data ?? [],
            ]);
            $dikirim++;
        }

        return $dikirim;
    }
}
