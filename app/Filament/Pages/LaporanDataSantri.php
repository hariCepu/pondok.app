<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\LaporanSantriPelajarChart;
use App\Filament\Widgets\LaporanSantriStats;
use App\Filament\Widgets\LaporanSantriStatusChart;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Pages\Page;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class LaporanDataSantri extends Page
{
    protected static ?string $title = 'Laporan Data Santri';

    protected static string|\UnitEnum|null $navigationGroup = 'Data Santri';

    protected static string|BackedEnum|null $navigationIcon =
        Heroicon::OutlinedDocumentChartBar;

    protected static ?string $navigationLabel = 'LAPORAN SANTRI';

    protected static ?int $navigationSort = 99;

    protected static bool $shouldRegisterNavigation = true;

    protected string $view = 'filament-panels::pages.page';

    protected function getHeaderActions(): array
    {
        return [
            Action::make('cetakLaporan')
                ->label('Cetak Laporan')
                ->icon('heroicon-o-printer')
                ->color('gray')
                ->url(route('laporan-santri'))
                ->openUrlInNewTab(),
        ];
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([

            Grid::make(1)
                ->schema([
                    ...$this->getWidgetsSchemaComponents([
                        LaporanSantriStats::class,
                    ]),
                ]),

            Grid::make(2)
                ->schema([
                    ...$this->getWidgetsSchemaComponents([
                        LaporanSantriStatusChart::class,
                        LaporanSantriPelajarChart::class,
                    ]),
                ]),

        ]);
    }

    public static function canAccess(): bool
    {
        return MenuAccess::can(static::class);
    }
}
