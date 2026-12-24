<?php

namespace App\Filament\Resources\KlasifikasiSantris;

use App\Filament\Resources\KlasifikasiSantris\Pages\CreateKlasifikasiSantri;
use App\Filament\Resources\KlasifikasiSantris\Pages\EditKlasifikasiSantri;
use App\Filament\Resources\KlasifikasiSantris\Pages\ListKlasifikasiSantris;
use App\Filament\Resources\KlasifikasiSantris\Pages\ViewKlasifikasiSantri;
use App\Filament\Resources\KlasifikasiSantris\Schemas\KlasifikasiSantriForm;
use App\Filament\Resources\KlasifikasiSantris\Schemas\KlasifikasiSantriInfolist;
use App\Filament\Resources\KlasifikasiSantris\Tables\KlasifikasiSantrisTable;
use App\Models\KlasifikasiSantri;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class KlasifikasiSantriResource extends Resource
{
    protected static ?string $model = KlasifikasiSantri::class;

    protected static string|\UnitEnum|null $navigationGroup = 'MASTER DATA';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBars3BottomLeft;

    protected static ?string $navigationLabel = 'Klasifikasi Santri';

    protected static ?string $modelLabel = 'Klasifikasi Santri';

    protected static ?string $pluralModelLabel = 'KLASIFIKASI SANTRI';

    protected static ?string $recordTitleAttribute = 'nama';

    protected static ?int $navigationSort = 12;

    public static function form(Schema $schema): Schema
    {
        return KlasifikasiSantriForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return KlasifikasiSantriInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return KlasifikasiSantrisTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListKlasifikasiSantris::route('/'),
            'create' => CreateKlasifikasiSantri::route('/create'),
            'view' => ViewKlasifikasiSantri::route('/{record}'),
            'edit' => EditKlasifikasiSantri::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return MenuAccess::can(static::class);
    }
}