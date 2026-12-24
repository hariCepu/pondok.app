<?php

namespace App\Filament\Widgets;

use App\Models\KegiatanSopir;
use App\Models\Kendaraan;
use App\Models\PemakaianKendaraan;
use App\Models\PencucianKendaraan;
use App\Models\Perbengkelan;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class BengkelSopirStats extends StatsOverviewWidget
{
    protected static bool $isDiscovered = false;

    public function getHeading(): string
    {
        return 'Ringkasan Bengkel & Sopir';
    }

    public function getDescription(): string
    {
        return 'Statistik kendaraan, perbengkelan, dan transportasi saat ini.';
    }

    protected function getStats(): array
    {
        $bulan = now()->startOfMonth();

        $kendaraan = Kendaraan::query()->count();
        $kendaraanAktif = Kendaraan::query()->where('aktif', true)->count();

        $perbaikanBulan = Perbengkelan::query()->where('tanggal', '>=', $bulan)->count();
        $biayaPerbaikanBulan = (float) Perbengkelan::query()
            ->where('tanggal', '>=', $bulan)
            ->where('status', Perbengkelan::STATUS_SELESAI)
            ->sum('biaya');
        $perbaikanAktif = Perbengkelan::query()
            ->whereIn('status', [Perbengkelan::STATUS_ANTRIAN, Perbengkelan::STATUS_PROSES])
            ->count();

        $pemakaianBulan = PemakaianKendaraan::query()->where('tanggal', '>=', $bulan)->count();
        $pemakaianBerjalan = PemakaianKendaraan::query()
            ->where('status', PemakaianKendaraan::STATUS_BERJALAN)
            ->count();

        $kegiatanBulan = KegiatanSopir::query()->where('tanggal', '>=', $bulan)->count();

        $pencucianBulan = PencucianKendaraan::query()->where('tanggal', '>=', $bulan)->count();
        $biayaPencucianBulan = (float) PencucianKendaraan::query()->where('tanggal', '>=', $bulan)->sum('biaya');

        return [

            Stat::make('TOTAL KENDARAAN', $kendaraan)
                ->icon(Heroicon::OutlinedTruck)
                ->color('primary')
                ->description($kendaraanAktif.' kendaraan aktif'),

            Stat::make('PERBAIKAN BULAN INI', $perbaikanBulan)
                ->icon(Heroicon::OutlinedWrench)
                ->color('success')
                ->description('Rp '.number_format($biayaPerbaikanBulan, 0, ',', '.').' (selesai)'),

            Stat::make('PERBAIKAN ANTRIAN / PROSES', $perbaikanAktif)
                ->icon(Heroicon::OutlinedClock)
                ->color('warning')
                ->description('Belum selesai dikerjakan'),

            Stat::make('PEMAKAIAN BULAN INI', $pemakaianBulan)
                ->icon(Heroicon::OutlinedMap)
                ->color('info')
                ->description($pemakaianBerjalan.' sedang digunakan'),

            Stat::make('KEGIATAN SOPIR BULAN INI', $kegiatanBulan)
                ->icon(Heroicon::OutlinedClipboardDocumentList)
                ->color('primary')
                ->description('Total kegiatan transportasi'),

            Stat::make('PENCUCIAN BULAN INI', $pencucianBulan)
                ->icon(Heroicon::OutlinedSparkles)
                ->color('success')
                ->description('Rp '.number_format($biayaPencucianBulan, 0, ',', '.').' total biaya'),

        ];
    }
}