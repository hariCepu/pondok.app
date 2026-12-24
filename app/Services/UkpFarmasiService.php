<?php

namespace App\Services;

use App\Models\UkpObat;
use App\Models\UkpStockMovement;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Mesin transaksi stok obat (Stock Movement).
 *
 * Semua perubahan stok WAJIB melalui service ini sehingga tercatat
 * sebagai histori dan tidak ada edit angka stok manual.
 */
class UkpFarmasiService
{
    /**
     * Obat masuk: menambah stok di unit gudang.
     */
    public function obatMasuk(
        int $obatId,
        float $jumlah,
        ?string $sumber = null,
        ?string $referensi = null,
        ?string $keterangan = null,
        ?User $user = null,
    ): UkpStockMovement {
        return DB::transaction(function () use ($obatId, $jumlah, $sumber, $referensi, $keterangan, $user) {
            $obat = UkpObat::lockForUpdate()->findOrFail($obatId);

            $stokSebelum = $obat->stok;
            $stokSesudah = $stokSebelum + $jumlah;

            $obat->update(['stok' => $stokSesudah]);

            return $this->record(
                $obat,
                'masuk',
                masuk: $jumlah,
                stokSebelum: $stokSebelum,
                stokSesudah: $stokSesudah,
                sumber: $sumber,
                referensi: $referensi,
                keterangan: $keterangan,
                user: $user,
            );
        });
    }

    /**
     * Pemberian / pengeluaran obat ke pasien.
     */
    public function obatKeluar(
        int $obatId,
        float $jumlah,
        ?int $pasienKesehatanId = null,
        ?string $tujuan = null,
        ?string $referensi = null,
        ?string $keterangan = null,
        ?int $petugasId = null,
        ?User $user = null,
    ): UkpStockMovement {
        return DB::transaction(function () use ($obatId, $jumlah, $pasienKesehatanId, $tujuan, $referensi, $keterangan, $petugasId, $user) {
            $obat = UkpObat::lockForUpdate()->findOrFail($obatId);

            if ($jumlah <= 0) {
                throw new \InvalidArgumentException('Jumlah keluar harus lebih dari 0.');
            }
            if ($jumlah > $obat->stok) {
                throw new \RuntimeException("Stok tidak mencukupi. Stok tersedia: {$obat->stok}.");
            }

            $stokSebelum = $obat->stok;
            $stokSesudah = $stokSebelum - $jumlah;

            $obat->update(['stok' => $stokSesudah]);

            return $this->record(
                $obat,
                'pemberian_pasien',
                keluar: $jumlah,
                stokSebelum: $stokSebelum,
                stokSesudah: $stokSesudah,
                pasienKesehatanId: $pasienKesehatanId,
                tujuan: $tujuan,
                referensi: $referensi,
                keterangan: $keterangan,
                petugasId: $petugasId,
                user: $user,
            );
        });
    }

    /**
     * Obat keluar umum (bukan pasien) mis. keperluan lain.
     */
    public function keluarUmum(
        int $obatId,
        float $jumlah,
        ?string $tujuan = null,
        ?string $referensi = null,
        ?string $keterangan = null,
        ?int $petugasId = null,
        ?User $user = null,
    ): UkpStockMovement {
        return $this->obatKeluar(
            $obatId,
            $jumlah,
            tujuan: $tujuan,
            referensi: $referensi,
            keterangan: $keterangan,
            petugasId: $petugasId,
            user: $user,
        );
    }

    /**
     * Transfer stok: keluar dari obat unit asal, catat masuk di obat unit tujuan.
     * Bila obat tujuan belum ada, buat dengan unit tujuan.
     */
    public function transferStok(
        int $obatId,
        int $dariUnitId,
        int $keUnitId,
        float $jumlah,
        ?int $petugasId = null,
        ?string $referensi = null,
        ?string $keterangan = null,
        ?User $user = null,
    ): void {
        DB::transaction(function () use ($obatId, $dariUnitId, $keUnitId, $jumlah, $petugasId, $referensi, $keterangan, $user) {
            $obatAsal = UkpObat::lockForUpdate()->where('id', $obatId)->where('unit_ukp_id', $dariUnitId)->first()
                ?? throw new \RuntimeException('Obat tidak ditemukan pada unit asal.');

            if ($jumlah <= 0 || $jumlah > $obatAsal->stok) {
                throw new \RuntimeException('Stok transfer tidak mencukupi pada unit asal.');
            }

            // Keluar dari asal
            $stokAsalSebelum = $obatAsal->stok;
            $obatAsal->update(['stok' => $stokAsalSebelum - $jumlah]);
            $this->record(
                $obatAsal,
                'transfer_keluar',
                keluar: $jumlah,
                stokSebelum: $stokAsalSebelum,
                stokSesudah: $stokAsalSebelum - $jumlah,
                tujuan: "unit:{$keUnitId}",
                referensi: $referensi,
                keterangan: $keterangan,
                petugasId: $petugasId,
                user: $user,
            );

            // Masuk ke tujuan (cek obat dgn kode sama di unit tujuan)
            $obatTujuan = UkpObat::where('kode', $obatAsal->kode)
                ->where('unit_ukp_id', $keUnitId)
                ->lockForUpdate()
                ->first();

            if (! $obatTujuan) {
                $obatTujuan = UkpObat::create([
                    'kode' => $obatAsal->kode,
                    'nama' => $obatAsal->nama,
                    'unit_ukp_id' => $keUnitId,
                    'kategori' => $obatAsal->kategori,
                    'satuan' => $obatAsal->satuan,
                    'stok' => 0,
                    'stok_minimum' => $obatAsal->stok_minimum,
                    'batch' => $obatAsal->batch,
                    'tanggal_kadaluarsa' => $obatAsal->tanggal_kadaluarsa,
                    'aktif' => true,
                ]);
            }

            $stokTujuanSebelum = $obatTujuan->stok;
            $obatTujuan->update(['stok' => $stokTujuanSebelum + $jumlah]);
            $this->record(
                $obatTujuan,
                'transfer_masuk',
                masuk: $jumlah,
                stokSebelum: $stokTujuanSebelum,
                stokSesudah: $stokTujuanSebelum + $jumlah,
                sumber: "unit:{$dariUnitId}",
                referensi: $referensi,
                keterangan: $keterangan,
                petugasId: $petugasId,
                user: $user,
            );
        });
    }

    /**
     * Penyesuaian stok (mis. koreksi, rusak, kadaluarsa).
     *
     * @param  'penyesuaian'|'rusak'|'kadaluarsa'  $jenis
     */
    public function penyesuaian(
        int $obatId,
        float $jumlahKeluar,
        string $jenis = 'penyesuaian',
        ?string $keterangan = null,
        ?User $user = null,
    ): UkpStockMovement {
        return DB::transaction(function () use ($obatId, $jumlahKeluar, $jenis, $keterangan, $user) {
            $obat = UkpObat::lockForUpdate()->findOrFail($obatId);
            $jumlahKeluar = min($jumlahKeluar, $obat->stok);

            $stokSebelum = $obat->stok;
            $stokSesudah = $stokSebelum - $jumlahKeluar;
            $obat->update(['stok' => $stokSesudah]);

            return $this->record(
                $obat,
                $jenis,
                keluar: $jumlahKeluar,
                stokSebelum: $stokSebelum,
                stokSesudah: $stokSesudah,
                keterangan: $keterangan,
                user: $user,
            );
        });
    }

    private function record(
        UkpObat $obat,
        string $jenis,
        float $stokSebelum,
        float $stokSesudah,
        float $masuk = 0,
        float $keluar = 0,
        ?string $sumber = null,
        ?string $tujuan = null,
        ?int $pasienKesehatanId = null,
        ?int $petugasId = null,
        ?string $referensi = null,
        ?string $keterangan = null,
        ?User $user = null,
    ): UkpStockMovement {
        return UkpStockMovement::create([
            'obat_id' => $obat->id,
            'unit_ukp_id' => $obat->unit_ukp_id,
            'tanggal' => now()->toDateString(),
            'jam' => now()->toTimeString(),
            'jenis' => $jenis,
            'jumlah_masuk' => $masuk,
            'jumlah_keluar' => $keluar,
            'stok_sebelum' => $stokSebelum,
            'stok_sesudah' => $stokSesudah,
            'sumber' => $sumber,
            'tujuan' => $tujuan,
            'pasien_kesehatan_id' => $pasienKesehatanId,
            'petugas_id' => $petugasId,
            'referensi' => $referensi,
            'keterangan' => $keterangan,
            'created_by' => $user?->id,
        ]);
    }
}
