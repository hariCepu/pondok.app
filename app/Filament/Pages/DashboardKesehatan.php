<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\KesehatanStats;
use App\Filament\Widgets\PasienUnitChart;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class DashboardKesehatan extends Page
{
    protected static ?string $title = 'Dashboard Kesehatan';

    protected static string|\UnitEnum|null $navigationGroup = 'Bidang Kesehatan';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHeart;

    protected static ?string $navigationLabel = 'DASHBOARD KESEHATAN';

    protected static ?int $navigationSort = 1;

    protected static bool $shouldRegisterNavigation = true;

    protected string $view = 'filament-panels::pages.page';

    public function content(Schema $schema): Schema
    {
        return $schema->components([

            Grid::make(1)
                ->schema([
                    ...$this->getWidgetsSchemaComponents([
                        KesehatanStats::class,
                    ]),
                ]),

            Grid::make(1)
                ->schema([
                    ...$this->getWidgetsSchemaComponents([
                        PasienUnitChart::class,
                    ]),
                ]),

        ]);
    }

    public static function canAccess(): bool
    {
        return MenuAccess::can(static::class);
    }
}
