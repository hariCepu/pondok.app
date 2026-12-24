<?php

namespace App\Filament\Pages;

use App\Models\UkpPemeriksaan;
use App\Models\UkpRawatInap;
use App\Models\UkpRujukan;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class LaporanUKP extends Page
{
    protected static ?string $title = 'Laporan Kesehatan UKP';

    protected static string|\UnitEnum|null $navigationGroup = 'Bidang Kesehatan';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentChartBar;

    protected static ?string $navigationLabel = 'LAPORAN KESEHATAN UKP';

    protected static ?int $navigationSort = 3;

    protected static bool $shouldRegisterNavigation = true;

    protected string $view = 'filament.pages.laporan-ukp';

    public function getData(): array
    {
        $unitId = auth()->user()?->unit_ukp_id;

        $pemeriksaanHariIni = UkpPemeriksaan::query()
            ->when($unitId, fn ($q) => $q->where('unit_ukp_id', $unitId))
            ->with('pasienKesehatan', 'unit')
            ->whereDate('tanggal', today())
            ->latest()
            ->get();

        $rawatInapAktif = UkpRawatInap::query()
            ->when($unitId, fn ($q) => $q->where('unit_ukp_id', $unitId))
            ->with('pasienKesehatan', 'unit', 'bed')
            ->whereIn('status', ['dirawat', 'observasi', 'menunggu_rujukan'])
            ->latest('tanggal_masuk')
            ->get();

        $rujukan = UkpRujukan::query()
            ->when(
                $unitId,
                fn ($q) => $q->whereHas('pasienKesehatan', fn ($p) => $p->where('unit_ukp_id', $unitId))
            )
            ->with('pasienKesehatan')
            ->latest()
            ->limit(30)
            ->get();

        return [
            'pemeriksaan_hari_ini' => $pemeriksaanHariIni,
            'rawat_inap_aktif' => $rawatInapAktif,
            'rujukan' => $rujukan,
        ];
    }

    public static function canAccess(): bool
    {
        return MenuAccess::can(static::class);
    }
}
