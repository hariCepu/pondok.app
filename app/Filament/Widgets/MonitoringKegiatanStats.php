<?php

namespace App\Filament\Widgets;

use App\Models\Pelanggaran;
use App\Models\Pembinaan;
use App\Models\PresensiKegiatan;
use App\Models\Santri;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class MonitoringKegiatanStats extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getColumns(): int
    {
        return 4;
    }

    protected function getStats(): array
    {
        $today = now()->format('Y-m-d');

        $totalSantri = Santri::where('aktif', true)->count();

        $hadir = PresensiKegiatan::whereDate('tanggal', $today)->where('status', 'hadir')->count();
        $terlambat = PresensiKegiatan::whereDate('tanggal', $today)->where('status', 'terlambat')->count();
        $izin = PresensiKegiatan::whereDate('tanggal', $today)->where('status', 'izin')->count();
        $sakit = PresensiKegiatan::whereDate('tanggal', $today)->where('status', 'sakit')->count();
        $tidakHadir = PresensiKegiatan::whereDate('tanggal', $today)->where('status', 'tidak_hadir')->count();

        $kegiatanHariIni = PresensiKegiatan::whereDate('tanggal', $today)
            ->distinct('jadwal_kegiatan_id')
            ->count('jadwal_kegiatan_id');

        $pelanggaranHariIni = Pelanggaran::whereDate('tanggal', $today)->count();

        $pembinaanBelum = Pembinaan::whereIn('status', ['belum_dilaksanakan', 'proses'])->count();

        return [

            Stat::make('SANTRI AKTIF', $totalSantri)
                ->color('primary')
                ->description('Total santri aktif'),

            Stat::make('HADIR HARI INI', $hadir)
                ->color('success')
                ->description('Presensi kegiatan'),

            Stat::make('TERLAMBAT', $terlambat)
                ->color('warning'),

            Stat::make('TIDAK HADIR', $tidakHadir)
                ->color('gray'),

            Stat::make('IZIN', $izin)
                ->color('info'),

            Stat::make('SAKIT', $sakit)
                ->color('danger'),

            Stat::make('KEGIATAN HARI INI', $kegiatanHariIni)
                ->color('primary')
                ->description('Jadwal dengan presensi'),

            Stat::make('PELANGGARAN HARI INI', $pelanggaranHariIni)
                ->color('danger'),

            Stat::make('PEMBINAAN BELUM SELESAI', $pembinaanBelum)
                ->color('warning'),

        ];
    }
}
