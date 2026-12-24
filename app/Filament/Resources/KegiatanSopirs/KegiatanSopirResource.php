<?php

namespace App\Filament\Resources\KegiatanSopirs;

use App\Filament\Resources\KegiatanSopirs\Pages\CreateKegiatanSopir;
use App\Filament\Resources\KegiatanSopirs\Pages\EditKegiatanSopir;
use App\Filament\Resources\KegiatanSopirs\Pages\ListKegiatanSopirs;
use App\Filament\Resources\KegiatanSopirs\Pages\ViewKegiatanSopir;
use App\Filament\Resources\KegiatanSopirs\Schemas\KegiatanSopirForm;
use App\Filament\Resources\KegiatanSopirs\Schemas\KegiatanSopirInfolist;
use App\Filament\Resources\KegiatanSopirs\Tables\KegiatanSopirsTable;
use App\Models\KegiatanSopir;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class KegiatanSopirResource extends Resource
{
    protected static ?string $model = KegiatanSopir::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Bidang Bengkel & Sopir';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static ?string $navigationLabel = 'Kegiatan Sopir';

    protected static ?string $modelLabel = 'Kegiatan Sopir';

    protected static ?string $pluralModelLabel = 'KEGIATAN SOPIR';

    protected static ?string $recordTitleAttribute = 'tujuan';

    protected static ?int $navigationSort = 11;

    public static function form(Schema $schema): Schema
    {
        return KegiatanSopirForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return KegiatanSopirInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return KegiatanSopirsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListKegiatanSopirs::route('/'),
            'create' => CreateKegiatanSopir::route('/create'),
            'view' => ViewKegiatanSopir::route('/{record}'),
            'edit' => EditKegiatanSopir::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return MenuAccess::can(static::class);
    }
}