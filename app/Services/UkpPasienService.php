<?php

namespace App\Services;

use App\Models\Guru;
use App\Models\Santri;
use App\Models\Tamu;
use App\Models\UkpPasienKesehatan;
use App\Models\User;

/**
 * Registrasi pasien kesehatan UKP & resolve sumber pasien
 * tanpa menduplikasi data master santri/guru/tamu.
 */
class UkpPasienService
{
    /**
     * Membuat / mengambil profil pasien kesehatan dari sumber master.
     *
     * @param  'santri'|'guru'|'tamu'  $pasienType
     */
    public function daftarkan(
        int $unitUkpId,
        string $pasienType,
        ?int $santriId = null,
        ?int $guruId = null,
        ?int $tamuId = null,
        ?User $user = null,
    ): UkpPasienKesehatan {
        // Ambil data sumber untuk snapshot nama & gender.
        [$nama, $jenisKelamin] = $this->resolveIdentitas($pasienType, $santriId, $guruId, $tamuId);

        // Cegah duplikasi profil aktif utk sumber yang sama & unit sama.
        return UkpPasienKesehatan::firstOrCreate(
            [
                'unit_ukp_id' => $unitUkpId,
                'pasien_type' => $pasienType,
                'santri_id' => $santriId,
                'guru_id' => $guruId,
                'tamu_id' => $tamuId,
            ],
            [
                'nama_lengkap' => $nama,
                'jenis_kelamin' => $jenisKelamin,
                'status' => 'aktif',
                'created_by' => $user?->id,
            ],
        );
    }

    /**
     * Registrasi tamu cepat (menulis ke tabel tamus yang sudah ada),
     * lalu pilih sebagai pasien guru? no -> tamu.
     */
    public function daftarTamuCepat(
        int $unitUkpId,
        string $namaTamu,
        ?string $jenisKelamin = null,
        ?string $nomorHp = null,
        ?string $asal = null,
        ?string $keperluan = null,
        ?User $user = null,
    ): UkpPasienKesehatan {
        $tamu = Tamu::create([
            'nama_tamu' => $namaTamu,
            'jenis_kelamin' => $jenisKelamin,
            'nomor_hp' => $nomorHp,
            'asal' => $asal,
            'keperluan' => $keperluan,
            'status_kunjungan' => 'Masuk',
        ]);

        return $this->daftarkan($unitUkpId, 'tamu', tamuId: $tamu->id, user: $user);
    }

    /**
     * Pasien dari guru (pengurus/pegawai).
     */
    public function daftarGuru(
        int $unitUkpId,
        int $guruId,
        ?User $user = null,
    ): UkpPasienKesehatan {
        return $this->daftarkan($unitUkpId, 'guru', guruId: $guruId, user: $user);
    }

    /**
     * Pasien dari santri.
     */
    public function daftarSantri(
        int $unitUkpId,
        int $santriId,
        ?User $user = null,
    ): UkpPasienKesehatan {
        return $this->daftarkan($unitUkpId, 'santri', santriId: $santriId, user: $user);
    }

    private function resolveIdentitas(string $pasienType, ?int $santriId, ?int $guruId, ?int $tamuId): array
    {
        return match ($pasienType) {
            'santri' => $this->santriIdentitas($santriId),
            'guru' => $this->guruIdentitas($guruId),
            'tamu' => $this->tamuIdentitas($tamuId),
            default => [null, null],
        };
    }

    private function santriIdentitas(?int $id): array
    {
        $s = $id ? Santri::find($id) : null;
        if (! $s) {
            throw new \InvalidArgumentException('Santri tidak ditemukan.');
        }

        return [$s->nama, $s->jenis_kelamin];
    }

    private function guruIdentitas(?int $id): array
    {
        $g = $id ? Guru::find($id) : null;
        if (! $g) {
            throw new \InvalidArgumentException('Guru/Pegawai tidak ditemukan.');
        }

        return [$g->nama, $g->jenis_kelamin];
    }

    private function tamuIdentitas(?int $id): array
    {
        $t = $id ? Tamu::find($id) : null;
        if (! $t) {
            return [null, null];
        }

        return [$t->nama_tamu, $t->jenis_kelamin];
    }
}
