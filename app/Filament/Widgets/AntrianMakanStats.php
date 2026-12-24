<?php

namespace App\Filament\Widgets;

use App\Models\AntrianMakan;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AntrianMakanStats extends StatsOverviewWidget
{
    protected function getColumns(): int
    {
        return 5;
    }

    protected function getStats(): array
    {
        $today = now()->format('Y-m-d');

        $total = AntrianMakan::whereDate('scanned_at', $today)->count();
        $santri = AntrianMakan::whereDate('scanned_at', $today)->where('kategori', 'santri')->count();
        $pengurus = AntrianMakan::whereDate('scanned_at', $today)->where('kategori', 'pengurus')->count();
        $tamuUmum = AntrianMakan::whereDate('scanned_at', $today)->where('kategori', 'tamu_umum')->count();
        $tamuVvip = AntrianMakan::whereDate('scanned_at', $today)->where('kategori', 'tamu_vvip')->count();

        return [
            Stat::make('TOTAL HARI INI', $total)
                ->color('info')
                ->chart([7, 3, 10, 5, 15, 8, $total]),
            Stat::make('Santri', $santri)
                ->color('info'),
            Stat::make('Pengurus', $pengurus)
                ->color('warning'),
            Stat::make('Tamu Umum', $tamuUmum)
                ->color('success'),
            Stat::make('Tamu VVIP', $tamuVvip)
                ->color('danger'),
        ];
    }
}
