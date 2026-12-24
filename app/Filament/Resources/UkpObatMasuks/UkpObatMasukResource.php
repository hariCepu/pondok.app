<?php

namespace App\Filament\Resources\UkpObatMasuks;

use App\Filament\Resources\UkpObatMasuks\Pages\CreateUkpObatMasuk;
use App\Filament\Resources\UkpObatMasuks\Pages\EditUkpObatMasuk;
use App\Filament\Resources\UkpObatMasuks\Pages\ListUkpObatMasuks;
use App\Filament\Resources\UkpObatMasuks\Pages\ViewUkpObatMasuk;
use App\Filament\Resources\UkpObatMasuks\Schemas\UkpObatMasukForm;
use App\Filament\Resources\UkpObatMasuks\Schemas\UkpObatMasukInfolist;
use App\Filament\Resources\UkpObatMasuks\Tables\UkpObatMasuksTable;
use App\Models\UkpObatMasuk;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class UkpObatMasukResource extends Resource
{
    protected static ?string $model = UkpObatMasuk::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Bidang Kesehatan';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedInboxArrowDown;

    protected static ?string $navigationLabel = 'Obat Masuk';

    protected static ?string $modelLabel = 'Obat Masuk';

    protected static ?string $pluralModelLabel = 'OBAT MASUK';

    protected static ?string $recordTitleAttribute = 'id';

    public static function form(Schema $schema): Schema
    {
        return UkpObatMasukForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return UkpObatMasukInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UkpObatMasuksTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListUkpObatMasuks::route('/'),
            'create' => CreateUkpObatMasuk::route('/create'),
            'view' => ViewUkpObatMasuk::route('/{record}'),
            'edit' => EditUkpObatMasuk::route('/{record}/edit'),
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
                fn ($q) => $q->where('unit_ukp_id', \Filament\Facades\Filament::auth()->user()->unit_ukp_id),
            );
    }
}