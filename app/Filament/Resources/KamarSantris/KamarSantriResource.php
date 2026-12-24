<?php

namespace App\Filament\Resources\KamarSantris;

use App\Filament\Resources\KamarSantris\Pages\CreateKamarSantri;
use App\Filament\Resources\KamarSantris\Pages\EditKamarSantri;
use App\Filament\Resources\KamarSantris\Pages\ListKamarSantris;
use App\Filament\Resources\KamarSantris\Pages\ViewKamarSantri;
use App\Filament\Resources\KamarSantris\Schemas\KamarSantriForm;
use App\Filament\Resources\KamarSantris\Schemas\KamarSantriInfolist;
use App\Filament\Resources\KamarSantris\Tables\KamarSantrisTable;
use App\Models\KamarSantri;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class KamarSantriResource extends Resource
{
    protected static ?string $model = KamarSantri::class;

    protected static ?string $navigationLabel = 'KAMAR SANTRI';

    protected static ?string $modelLabel = 'KAMAR SANTRI';

    protected static ?string $pluralModelLabel = 'DATA KAMAR SANTRI';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingOffice2;

    protected static string|\UnitEnum|null $navigationGroup = 'Data Santri';

    protected static ?string $recordTitleAttribute = 'nama_kamar';

    public static function form(Schema $schema): Schema
    {
        return KamarSantriForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return KamarSantriInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return KamarSantrisTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListKamarSantris::route('/'),
            'create' => CreateKamarSantri::route('/create'),
            'view' => ViewKamarSantri::route('/{record}'),
            'edit' => EditKamarSantri::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return MenuAccess::can(static::class);
    }
}
