<?php

namespace App\Services;

use App\Models\UkpObat;
use App\Models\UkpPemeriksaan;
use App\Models\UkpRawatInap;
use App\Models\UkpRujukan;

/**
 * Data agregat untuk dashboard & laporan kesehatan UKP.
 */
class UkpReportingService
{
    /**
     * Ringkasan dashboard.
     */
    public function dashboard(?int $unitUkpId = null): array
    {
        $scope = fn ($q) => $unitUkpId
            ? (clone $q)->where('unit_ukp_id', $unitUkpId)
            : $q;

        $pasienHariIni = $scope(UkpPemeriksaan::query())->whereDate('tanggal', today())->count();
        $rawatJalanHariIni = $scope(\App\Models\UkpRawatJalan::query())
            ->whereDate('created_at', today())->count();
        $rawatInapAktif = $scope(UkpRawatInap::query())
            ->whereIn('status', ['dirawat', 'observasi', 'menunggu_rujukan'])->count();
        $rujukanAktif = $scope(UkpRujukan::query())
            ->whereIn('status', ['persiapan', 'dirujuk', 'ditangani_rs'])->count();

        $unitId = $unitUkpId;
        $pasienPutra = $unitId
            ? $this->pasienKategoriUnit($unitId, 'Laki-laki')
            : $this->pasienGlobalJenisKelamin('Laki-laki');
        $pasienPutri = $unitId
            ? $this->pasienKategoriUnit($unitId, 'Perempuan')
            : $this->pasienGlobalJenisKelamin('Perempuan');

        $stokMenipis = UkpObat::query()
            ->when($unitUkpId, fn ($q) => $q->where('unit_ukp_id', $unitUkpId))
            ->whereColumn('stok', '<=', 'stok_minimum')
            ->where('aktif', true)
            ->count();

        $kadaluarsa = UkpObat::query()
            ->when($unitUkpId, fn ($q) => $q->where('unit_ukp_id', $unitUkpId))
            ->whereNotNull('tanggal_kadaluarsa')
            ->whereBetween('tanggal_kadaluarsa', [today(), today()->addDays(90)])
            ->where('aktif', true)
            ->count();

        $aktivitasTerbaru = \App\Models\UkpStockMovement::query()
            ->with('obat', 'pasienKesehatan')
            ->latest()
            ->limit(10)
            ->get();

        return [
            'pasien_hari_ini' => $pasienHariIni,
            'rawat_jalan_hari_ini' => $rawatJalanHariIni,
            'rawat_inap_aktif' => $rawatInapAktif,
            'rujukan_aktif' => $rujukanAktif,
            'pasien_putra' => $pasienPutra,
            'pasien_putri' => $pasienPutri,
            'stok_menipis' => $stokMenipis,
            'obat_kadaluarsa' => $kadaluarsa,
            'aktivitas_terbaru' => $aktivitasTerbaru,
        ];
    }

    private function pasienGlobalJenisKelamin(string $jk): int
    {
        return \App\Models\UkpPasienKesehatan::query()
            ->where('status', 'aktif')
            ->where('jenis_kelamin', $jk)
            ->count();
    }

    private function pasienKategoriUnit(int $unitId, string $jk): int
    {
        return \App\Models\UkpPasienKesehatan::query()
            ->where('unit_ukp_id', $unitId)
            ->where('status', 'aktif')
            ->where('jenis_kelamin', $jk)
            ->count();
    }
}
