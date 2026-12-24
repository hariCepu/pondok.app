<?php

namespace App\Filament\Pages;

use App\Models\KegiatanSopir;
use App\Models\PemakaianKendaraan;
use App\Models\PencucianKendaraan;
use App\Models\Perbengkelan;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Http\Request;

class LaporanBengkelSopir extends Page
{
    protected static ?string $title = 'Laporan Bengkel & Sopir';

    protected static string|\UnitEnum|null $navigationGroup = 'Bidang Bengkel & Sopir';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentChartBar;

    protected static ?string $navigationLabel = 'LAPORAN BENGKEL & SOPIR';

    protected static ?int $navigationSort = 3;

    protected static bool $shouldRegisterNavigation = true;

    protected string $view = 'filament.pages.laporan-bengkel-sopir';

    public function getData(Request $request): array
    {
        $bulan = $request->query('bulan');

        $dari = $bulan
            ? \Carbon\Carbon::createFromFormat('Y-m', $bulan)->startOfMonth()
            : now()->startOfMonth();
        $sampai = (clone $dari)->endOfMonth();

        return [
            'dari' => $dari,
            'sampai' => $sampai,
            'bulan' => $bulan,
            'perbaikan' => Perbengkelan::query()
                ->with('kendaraan', 'jenisPerbaikan', 'penanggungJawab')
                ->whereBetween('tanggal', [$dari, $sampai])
                ->orderBy('tanggal')
                ->get(),
            'pemakaian' => PemakaianKendaraan::query()
                ->with('kendaraan', 'peminjam', 'sopir')
                ->whereBetween('tanggal', [$dari, $sampai])
                ->orderBy('tanggal')
                ->get(),
            'kegiatan' => KegiatanSopir::query()
                ->with('kendaraan', 'sopir')
                ->whereBetween('tanggal', [$dari, $sampai])
                ->orderBy('tanggal')
                ->get(),
            'pencucian' => PencucianKendaraan::query()
                ->with('kendaraan', 'petugas')
                ->whereBetween('tanggal', [$dari, $sampai])
                ->orderBy('tanggal')
                ->get(),
        ];
    }

    public static function canAccess(): bool
    {
        return MenuAccess::can(static::class);
    }
}