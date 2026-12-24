<?php

namespace App\Filament\Resources\UkpUnits;

use App\Filament\Resources\UkpUnits\Pages\CreateUkpUnit;
use App\Filament\Resources\UkpUnits\Pages\EditUkpUnit;
use App\Filament\Resources\UkpUnits\Pages\ListUkpUnits;
use App\Filament\Resources\UkpUnits\Pages\ViewUkpUnit;
use App\Filament\Resources\UkpUnits\Schemas\UkpUnitForm;
use App\Filament\Resources\UkpUnits\Schemas\UkpUnitInfolist;
use App\Filament\Resources\UkpUnits\Tables\UkpUnitsTable;
use App\Models\UkpUnit;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class UkpUnitResource extends Resource
{
    protected static ?string $model = UkpUnit::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Bidang Kesehatan';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingOffice2;

    protected static ?string $navigationLabel = 'Unit UKP';

    protected static ?string $modelLabel = 'Unit UKP';

    protected static ?string $pluralModelLabel = 'UNIT UKP';

    protected static ?string $recordTitleAttribute = 'nama';

    public static function form(Schema $schema): Schema
    {
        return UkpUnitForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return UkpUnitInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UkpUnitsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListUkpUnits::route('/'),
            'create' => CreateUkpUnit::route('/create'),
            'view' => ViewUkpUnit::route('/{record}'),
            'edit' => EditUkpUnit::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return MenuAccess::can(static::class);
    }
}