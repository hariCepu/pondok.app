<?php

namespace App\Services;

use App\Models\JadwalKegiatan;
use App\Models\PresensiKegiatan;
use App\Models\Santri;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class PresensiKegiatanScanner
{
    public const HARI_INDONESIA = [
        'Sunday' => 'minggu',
        'Monday' => 'senin',
        'Tuesday' => 'selasa',
        'Wednesday' => 'rabu',
        'Thursday' => 'kamis',
        'Friday' => 'jumat',
        'Saturday' => 'sabtu',
    ];

    /**
     * Catat presensi kegiatan secara otomatis berdasarkan hari & jam sekarang.
     *
     * @return array{success: bool, message: string, presensi?: PresensiKegiatan}
     */
    public function record(Santri $santri, Carbon $waktu = null, string $metode = 'rfid'): array
    {
        $waktu = $waktu ?? now();

        $jadwal = $this->findActiveJadwal($waktu);

        if (! $jadwal) {
            return [
                'success' => false,
                'message' => 'Tidak ada kegiatan aktif saat ini',
            ];
        }

        $sudah = PresensiKegiatan::where('jadwal_kegiatan_id', $jadwal->id)
            ->where('santri_id', $santri->id)
            ->whereDate('tanggal', $waktu->toDateString())
            ->exists();

        if ($sudah) {
            return [
                'success' => false,
                'message' => 'Santri sudah tercatat presensi kegiatan ini hari ini',
            ];
        }

        $kegiatanId = $jadwal->kegiatan_id;
        $status = $this->resolveStatus($jadwal, $waktu);
        $jamPresensi = $waktu->format('H:i:s');

        try {
            $presensi = DB::transaction(function () use ($jadwal, $kegiatanId, $santri, $waktu, $jamPresensi, $status, $metode) {
                return PresensiKegiatan::create([
                    'jadwal_kegiatan_id' => $jadwal->id,
                    'kegiatan_id' => $kegiatanId,
                    'santri_id' => $santri->id,
                    'tanggal' => $waktu->toDateString(),
                    'jam_presensi' => $jamPresensi,
                    'status' => $status,
                    'metode' => $metode,
                ]);
            });
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'message' => 'Gagal menyimpan presensi: ' . $e->getMessage(),
            ];
        }

        return [
            'success' => true,
            'message' => 'Presensi kegiatan dicatat',
            'presensi' => $presensi,
        ];
    }

    protected function findActiveJadwal(Carbon $waktu): ?JadwalKegiatan
    {
        $hari = $this->hariIndonesia($waktu);
        $jam = $waktu->format('H:i:s');

        return JadwalKegiatan::where('aktif', true)
            ->whereRaw('LOWER(hari) = ?', [$hari])
            ->where('jam_mulai', '<=', $jam)
            ->where('jam_selesai', '>=', $jam)
            ->orderBy('jam_mulai')
            ->first();
    }

    protected function resolveStatus(JadwalKegiatan $jadwal, Carbon $waktu): string
    {
        $tenggat = $this->timeToCarbon($jadwal->jam_mulai)
            ->addMinutes((int) $jadwal->toleransi_menit);

        return $waktu->greaterThan($tenggat) ? 'terlambat' : 'hadir';
    }

    protected function timeToCarbon(mixed $time): Carbon
    {
        if ($time instanceof Carbon) {
            return $time->copy();
        }

        return Carbon::createFromFormat('H:i:s', substr((string) $time, 0, 8));
    }

    protected function hariIndonesia(Carbon $waktu): string
    {
        return self::HARI_INDONESIA[$waktu->format('l')] ?? strtolower($waktu->format('l'));
    }
}
