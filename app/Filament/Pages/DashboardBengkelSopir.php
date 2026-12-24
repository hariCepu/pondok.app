<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\BengkelSopirStats;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class DashboardBengkelSopir extends Page
{
    protected static ?string $title = 'Dashboard Bengkel & Sopir';

    protected static string|\UnitEnum|null $navigationGroup = 'Bidang Bengkel & Sopir';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTruck;

    protected static ?string $navigationLabel = 'DASHBOARD BENGKEL & SOPIR';

    protected static ?int $navigationSort = 1;

    protected static bool $shouldRegisterNavigation = true;

    protected string $view = 'filament-panels::pages.page';

    public function content(Schema $schema): Schema
    {
        return $schema->components([

            Grid::make(1)
                ->schema([
                    ...$this->getWidgetsSchemaComponents([
                        BengkelSopirStats::class,
                    ]),
                ]),

        ]);
    }

    public static function canAccess(): bool
    {
        return MenuAccess::can(static::class);
    }
}