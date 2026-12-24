<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\PertamananStats;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class DashboardPertamanan extends Page
{
    protected static ?string $title = 'Dashboard Pertamanan & Green House';

    protected static string|\UnitEnum|null $navigationGroup = 'Bidang Pertamanan & Green House';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHomeModern;

    protected static ?string $navigationLabel = 'DASHBOARD PERTAMANAN';

    protected static ?int $navigationSort = 1;

    protected static bool $shouldRegisterNavigation = true;

    protected string $view = 'filament-panels::pages.page';

    public function content(Schema $schema): Schema
    {
        return $schema->components([

            Grid::make(1)
                ->schema([
                    ...$this->getWidgetsSchemaComponents([
                        PertamananStats::class,
                    ]),
                ]),

        ]);
    }

    public static function canAccess(): bool
    {
        return MenuAccess::can(static::class);
    }
}
