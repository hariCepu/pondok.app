<?php

namespace App\Filament\Pages;

use App\Models\PertamananHasil;
use App\Models\PertamananKasKecil;
use App\Models\PertamananKegiatan;
use App\Models\PertamananLokasi;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Http\Request;

class LaporanPertamanan extends Page
{
    protected static ?string $title = 'Laporan Pertamanan & Green House';

    protected static string|\UnitEnum|null $navigationGroup = 'Bidang Pertamanan & Green House';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentChartBar;

    protected static ?string $navigationLabel = 'LAPORAN PERTAMANAN';

    protected static ?int $navigationSort = 3;

    protected static bool $shouldRegisterNavigation = true;

    protected string $view = 'filament.pages.laporan-pertamanan';

    protected function getHeaderActions(): array
    {
        return [
            Action::make('cetak')
                ->label('Cetak Laporan')
                ->icon('heroicon-o-printer')
                ->color('gray')
                ->url(fn () => route('pertamanan-laporan', ['bulan' => request()->query('bulan')]))
                ->openUrlInNewTab(),
        ];
    }

    public function getData(Request $request): array
    {
        $bulan = $request->query('bulan');

        $dari = $bulan
            ? \Carbon\Carbon::createFromFormat('Y-m', $bulan)->startOfMonth()
            : now()->startOfMonth();
        $sampai = (clone $dari)->endOfMonth();

        $kegiatan = PertamananKegiatan::query()
            ->with('lokasi')
            ->whereBetween('tanggal', [$dari, $sampai])
            ->orderBy('tanggal')
            ->get();

        $hasil = PertamananHasil::query()
            ->with('lokasi')
            ->whereBetween('tanggal', [$dari, $sampai])
            ->orderBy('tanggal')
            ->get();

        $kas = PertamananKasKecil::query()
            ->whereBetween('tanggal', [$dari, $sampai])
            ->orderBy('tanggal')
            ->get();

        $saldoAwal = PertamananKasKecil::query()
            ->whereDate('tanggal', '<', $dari->toDateString())
            ->get()
            ->reduce(
                fn ($carry, $r) => $carry + ((float) $r->nominal * ($r->jenis === PertamananKasKecil::JENIS_DEBIT ? 1 : -1)),
                0
            );

        $pemasukan = $kas->where('jenis', PertamananKasKecil::JENIS_DEBIT)->values();
        $pengeluaran = $kas->where('jenis', PertamananKasKecil::JENIS_KREDIT)->values();
        $totalPemasukan = $pemasukan->sum(fn ($r) => (float) $r->nominal);
        $totalPengeluaran = $pengeluaran->sum(fn ($r) => (float) $r->nominal);
        $saldoAkhir = $saldoAwal + $totalPemasukan - $totalPengeluaran;

        $perKategori = $hasil->groupBy('kategori')->map(fn ($group) => $group->sum('total'));

        return [
            'dari' => $dari,
            'sampai' => $sampai,
            'bulan' => $bulan,
            'lokasiCount' => PertamananLokasi::count(),
            'kegiatan' => $kegiatan,
            'hasil' => $hasil,
            'perKategori' => $perKategori,
            'saldoAwal' => $saldoAwal,
            'pemasukan' => $pemasukan,
            'pengeluaran' => $pengeluaran,
            'totalPemasukan' => $totalPemasukan,
            'totalPengeluaran' => $totalPengeluaran,
            'saldoAkhir' => $saldoAkhir,
        ];
    }

    public static function canAccess(): bool
    {
        return MenuAccess::can(static::class);
    }
}
