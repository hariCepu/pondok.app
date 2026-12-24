<?php

namespace App\Filament\Resources\UkpMonitoringInaps;

use App\Filament\Resources\UkpMonitoringInaps\Pages\CreateUkpMonitoringInap;
use App\Filament\Resources\UkpMonitoringInaps\Pages\EditUkpMonitoringInap;
use App\Filament\Resources\UkpMonitoringInaps\Pages\ListUkpMonitoringInaps;
use App\Filament\Resources\UkpMonitoringInaps\Pages\ViewUkpMonitoringInap;
use App\Filament\Resources\UkpMonitoringInaps\Schemas\UkpMonitoringInapForm;
use App\Filament\Resources\UkpMonitoringInaps\Schemas\UkpMonitoringInapInfolist;
use App\Filament\Resources\UkpMonitoringInaps\Tables\UkpMonitoringInapsTable;
use App\Models\UkpMonitoringInap;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class UkpMonitoringInapResource extends Resource
{
    protected static ?string $model = UkpMonitoringInap::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Bidang Kesehatan';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHeart;

    protected static ?string $navigationLabel = 'Monitoring Rawat Inap';

    protected static ?string $modelLabel = 'Monitoring';

    protected static ?string $pluralModelLabel = 'MONITORING RAWAT INAP';

    protected static ?string $recordTitleAttribute = 'id';

    public static function form(Schema $schema): Schema
    {
        return UkpMonitoringInapForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return UkpMonitoringInapInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UkpMonitoringInapsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListUkpMonitoringInaps::route('/'),
            'create' => CreateUkpMonitoringInap::route('/create'),
            'view' => ViewUkpMonitoringInap::route('/{record}'),
            'edit' => EditUkpMonitoringInap::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return MenuAccess::can(static::class);
    }

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::getEloquentQuery()
            ->when(
                \Filament\Facades\Filament::auth()->user()?->unit_ukp_id,
                fn ($q) => $q->whereHas('rawatInap', fn ($q) => $q->where('unit_ukp_id', \Filament\Facades\Filament::auth()->user()->unit_ukp_id)),
            );
    }
}