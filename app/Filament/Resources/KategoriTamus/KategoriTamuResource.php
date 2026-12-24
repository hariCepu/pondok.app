<?php

namespace App\Filament\Resources\KategoriTamus;

use App\Filament\Resources\KategoriTamus\Pages\CreateKategoriTamu;
use App\Filament\Resources\KategoriTamus\Pages\EditKategoriTamu;
use App\Filament\Resources\KategoriTamus\Pages\ListKategoriTamus;
use App\Filament\Resources\KategoriTamus\Pages\ViewKategoriTamu;
use App\Filament\Resources\KategoriTamus\Schemas\KategoriTamuForm;
use App\Filament\Resources\KategoriTamus\Schemas\KategoriTamuInfolist;
use App\Filament\Resources\KategoriTamus\Tables\KategoriTamusTable;
use App\Models\KategoriTamu;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class KategoriTamuResource extends Resource
{
    protected static ?string $model = KategoriTamu::class;

    protected static ?string $navigationLabel = 'KATEGORI TAMU';

    protected static ?string $modelLabel = 'KATEGORI TAMU';

    protected static ?string $pluralModelLabel = 'KATEGORI TAMU';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static string|\UnitEnum|null $navigationGroup = 'MASTER DATA';

    protected static ?string $recordTitleAttribute = 'nama';

    public static function form(Schema $schema): Schema
    {
        return KategoriTamuForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return KategoriTamuInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return KategoriTamusTable::configure($table);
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
            'index' => ListKategoriTamus::route('/'),
            'create' => CreateKategoriTamu::route('/create'),
            'view' => ViewKategoriTamu::route('/{record}'),
            'edit' => EditKategoriTamu::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return MenuAccess::can(static::class);
    }
}
