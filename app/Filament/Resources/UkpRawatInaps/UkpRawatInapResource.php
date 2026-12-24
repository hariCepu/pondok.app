<?php

namespace App\Filament\Resources\UkpRawatInaps;

use App\Filament\Resources\UkpRawatInaps\Pages\CreateUkpRawatInap;
use App\Filament\Resources\UkpRawatInaps\Pages\EditUkpRawatInap;
use App\Filament\Resources\UkpRawatInaps\Pages\ListUkpRawatInaps;
use App\Filament\Resources\UkpRawatInaps\Pages\ViewUkpRawatInap;
use App\Filament\Resources\UkpRawatInaps\Relations\MonitoringInapsRelationManager;
use App\Filament\Resources\UkpRawatInaps\Schemas\UkpRawatInapForm;
use App\Filament\Resources\UkpRawatInaps\Schemas\UkpRawatInapInfolist;
use App\Filament\Resources\UkpRawatInaps\Tables\UkpRawatInapsTable;
use App\Models\UkpRawatInap;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class UkpRawatInapResource extends Resource
{
    protected static ?string $model = UkpRawatInap::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Bidang Kesehatan';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAcademicCap;

    protected static ?string $navigationLabel = 'Rawat Inap';

    protected static ?string $modelLabel = 'Rawat Inap';

    protected static ?string $pluralModelLabel = 'RAWAT INAP';

    public static function form(Schema $schema): Schema
    {
        return UkpRawatInapForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return UkpRawatInapInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UkpRawatInapsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            MonitoringInapsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListUkpRawatInaps::route('/'),
            'create' => CreateUkpRawatInap::route('/create'),
            'view' => ViewUkpRawatInap::route('/{record}'),
            'edit' => EditUkpRawatInap::route('/{record}/edit'),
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
                Filament::auth()->user()?->unit_ukp_id,
                fn ($q) => $q->where('unit_ukp_id', Filament::auth()->user()->unit_ukp_id),
            );
    }
}
