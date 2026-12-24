<?php

namespace App\Filament\Widgets;

use App\Models\Santri;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class LaporanSantriStats extends StatsOverviewWidget
{
    protected static bool $isDiscovered = false;

    public function getHeading(): string
    {
        return 'Ringkasan Data Santri';
    }

    public function getDescription(): string
    {
        return 'Statistik keseluruhan santri pada pondok.';
    }

    protected function getStats(): array
    {
        $total = Santri::count();
        $baruBulanIni = Santri::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
        $sekolah = Santri::distinct('pelajar_id')->count('pelajar_id');
        $rfidAktif = Santri::where('rfid_status', 'aktif')->count();
        $qrcodeAktif = Santri::where('qrcode_status', 'aktif')->count();

        return [

            Stat::make('TOTAL SANTRI', $total)
                ->icon(Heroicon::OutlinedUsers)
                ->color('primary')
                ->description('Seluruh data santri')
                ->chart([4, 8, 6, 12, 9, 15, $total]),

            Stat::make('SANTRI BARU BULAN INI', $baruBulanIni)
                ->icon(Heroicon::OutlinedArrowTrendingUp)
                ->color('success')
                ->description(now()->translatedFormat('F Y'))
                ->descriptionIcon(Heroicon::OutlinedCalendarDays),

            Stat::make('REFERENSI PELAJAR', $sekolah)
                ->icon(Heroicon::OutlinedAcademicCap)
                ->color('info')
                ->description('Jenis pendidikan terdata'),

            Stat::make('RFID AKTIF', $rfidAktif)
                ->icon(Heroicon::OutlinedIdentification)
                ->color('warning')
                ->description(fn () => $total ? round(($rfidAktif / $total) * 100).'% dari total santri' : 'Belum ada santri'),

            Stat::make('QRCODE AKTIF', $qrcodeAktif)
                ->icon(Heroicon::OutlinedQrCode)
                ->color('info')
                ->description(fn () => $total ? round(($qrcodeAktif / $total) * 100).'% dari total santri' : 'Belum ada santri'),

        ];
    }
}
