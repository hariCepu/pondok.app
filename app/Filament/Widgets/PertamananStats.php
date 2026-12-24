<?php

namespace App\Filament\Widgets;

use App\Models\PertamananHasil;
use App\Models\PertamananKasKecil;
use App\Models\PertamananKegiatan;
use App\Models\PertamananLokasi;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PertamananStats extends StatsOverviewWidget
{
    protected static bool $isDiscovered = false;

    public function getHeading(): string
    {
        return 'Ringkasan Pertamanan & Green House';
    }

    public function getDescription(): string
    {
        return 'Statistik lokasi, kegiatan, hasil, dan kas kecil saat ini.';
    }

    protected function getStats(): array
    {
        $bulan = now()->startOfMonth();

        $kegiatanBulan = PertamananKegiatan::whereBetween('tanggal', [$bulan, now()])->count();
        $jumlahPanen = PertamananKegiatan::where('jenis_kegiatan', PertamananKegiatan::JENIS_PANEN)
            ->whereBetween('tanggal', [$bulan, now()])->count();

        $totalHasilBulan = PertamananHasil::whereBetween('tanggal', [$bulan, now()])->sum('total');
        $hasilPerkebunan = PertamananHasil::where('kategori', PertamananHasil::KATEGORI_PERKEBUNAN)->whereBetween('tanggal', [$bulan, now()])->sum('total');
        $hasilPeternakan = PertamananHasil::where('kategori', PertamananHasil::KATEGORI_PETERNAKAN)->whereBetween('tanggal', [$bulan, now()])->sum('total');
        $hasilPerikanan = PertamananHasil::where('kategori', PertamananHasil::KATEGORI_PERIKANAN)->whereBetween('tanggal', [$bulan, now()])->sum('total');

        $kas = PertamananKasKecil::query()
            ->get()
            ->reduce(fn ($carry, $r) => $carry + ((float) $r->nominal * ($r->jenis === PertamananKasKecil::JENIS_DEBIT ? 1 : -1)), 0);

        return [
            Stat::make('TOTAL LOKASI', PertamananLokasi::count())
                ->description('Green house & lahan')
                ->icon(Heroicon::OutlinedHomeModern)
                ->color('primary'),

            Stat::make('KEGIATAN BULAN INI', $kegiatanBulan)
                ->description("$jumlahPanen kegiatan panen")
                ->icon(Heroicon::OutlinedSquares2x2)
                ->color('success'),

            Stat::make('HASIL BULAN INI', 'Rp '.number_format((float) $totalHasilBulan, 0, ',', '.'))
                ->description("Perkebunan {$hasilPerkebunan} • Peternakan {$hasilPeternakan} • Perikanan {$hasilPerikanan}")
                ->icon(Heroicon::OutlinedShoppingBag)
                ->color('warning'),

            Stat::make('SALDO KAS KECIL', 'Rp '.number_format((float) $kas, 0, ',', '.'))
                ->description('Saldo berjalan kas kecil')
                ->icon(Heroicon::OutlinedBanknotes)
                ->color('danger'),
        ];
    }
}
