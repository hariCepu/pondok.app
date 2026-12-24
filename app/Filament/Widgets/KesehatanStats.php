<?php

namespace App\Filament\Widgets;

use App\Services\UkpReportingService;
use Filament\Facades\Filament;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class KesehatanStats extends StatsOverviewWidget
{
    protected static bool $isDiscovered = false;

    protected function getData(): array
    {
        return app(UkpReportingService::class)->dashboard(
            Filament::auth()->user()?->unit_ukp_id,
        );
    }

    public function getHeading(): string
    {
        return 'Ringkasan Pelayanan Kesehatan';
    }

    public function getDescription(): string
    {
        return 'Statistik pelayanan UKP saat ini.';
    }

    protected function getStats(): array
    {
        $d = $this->getData();

        return [

            Stat::make('PASIEN DIPERIKSA HARI INI', $d['pasien_hari_ini'])
                ->icon(Heroicon::OutlinedClipboardDocumentCheck)
                ->color('primary')
                ->description('Jumlah pemeriksaan hari ini'),

            Stat::make('RAWAT JALAN HARI INI', $d['rawat_jalan_hari_ini'])
                ->icon(Heroicon::OutlinedArrowRightEndOnRectangle)
                ->color('success')
                ->description('Pasien rawat jalan hari ini'),

            Stat::make('RAWAT INAP AKTIF', $d['rawat_inap_aktif'])
                ->icon(Heroicon::OutlinedHeart)
                ->color('warning')
                ->description('Pasien yang masih dirawat'),

            Stat::make('RUJUKAN AKTIF', $d['rujukan_aktif'])
                ->icon(Heroicon::OutlinedTruck)
                ->color('danger')
                ->description('Rujukan yang belum selesai'),

            Stat::make('PASEN PUTRA', $d['pasien_putra'])
                ->icon(Heroicon::OutlinedUserGroup)
                ->color('info')
                ->description('Pasien laki-laki terdaftar'),

            Stat::make('PASEN PUTRI', $d['pasien_putri'])
                ->icon(Heroicon::OutlinedUserGroup)
                ->color('info')
                ->description('Pasien perempuan terdaftar'),

            Stat::make('STOK MENIPIS', $d['stok_menipis'])
                ->icon(Heroicon::OutlinedExclamationTriangle)
                ->color('danger')
                ->description('Obat dengan stok <= minimum'),

            Stat::make('OBAT KADALUARSA (90 HARI)', $d['obat_kadaluarsa'])
                ->icon(Heroicon::OutlinedClock)
                ->color('warning')
                ->description('Obat yang akan kadaluarsa'),

        ];
    }
}
