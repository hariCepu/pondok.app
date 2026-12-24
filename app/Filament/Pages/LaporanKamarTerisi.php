<?php

namespace App\Filament\Pages;

use App\Filament\Resources\Kamars\KamarResource;
use App\Filament\Resources\TamuRombongans\TamuRombonganResource;
use App\Support\LaporanKamarTerisiService;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Http\Request;

class LaporanKamarTerisi extends Page
{
    protected static ?string $title = 'Laporan Kamar Terisi Tamu';

    protected static ?string $slug = 'laporan-kamar-terisi';

    protected static string|\UnitEnum|null $navigationGroup = 'PENGUNJUNG';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentChartBar;

    protected static ?string $navigationLabel = 'Laporan Kamar Terisi Tamu';

    protected static ?int $navigationSort = 4;

    protected static bool $shouldRegisterNavigation = true;

    protected string $view = 'filament.pages.laporan-kamar-terisi';

    public function getData(Request $request): array
    {
        $filters = LaporanKamarTerisiService::filtersFromRequest($request);
        $report = LaporanKamarTerisiService::getReport($filters);
        $query = LaporanKamarTerisiService::queryParameters($filters);
        $printMode = $request->boolean('print');

        return array_merge($report, [
            'filters' => $filters,
            'query' => $query,
            'printMode' => $printMode,
            'printUrl' => route('filament.admin.pages.laporan-kamar-terisi', array_merge($query, ['print' => 1])),
            'excelUrl' => route('laporan-kamar-terisi.export', $query),
            'tanggalCetak' => now()->format('d-m-Y'),
        ]);
    }

    public static function canAccess(): bool
    {
        return MenuAccess::can(static::class)
            || MenuAccess::can(KamarResource::class)
            || MenuAccess::can(TamuRombonganResource::class);
    }
}
