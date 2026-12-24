<?php

namespace App\Filament\Resources\PresensiKegiatans;

use App\Filament\Resources\PresensiKegiatans\Pages\CreatePresensiKegiatan;
use App\Filament\Resources\PresensiKegiatans\Pages\EditPresensiKegiatan;
use App\Filament\Resources\PresensiKegiatans\Pages\ListPresensiKegiatans;
use App\Filament\Resources\PresensiKegiatans\Pages\ViewPresensiKegiatan;
use App\Filament\Resources\PresensiKegiatans\Schemas\PresensiKegiatanForm;
use App\Filament\Resources\PresensiKegiatans\Tables\PresensiKegiatansTable;
use App\Models\PresensiKegiatan;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PresensiKegiatanResource extends Resource
{
    protected static ?string $model = PresensiKegiatan::class;

    protected static string|BackedEnum|null $navigationIcon =
        Heroicon::OutlinedClipboardDocumentCheck;

    protected static string|\UnitEnum|null $navigationGroup =
        'Monitoring Kegiatan';

    protected static ?string $navigationLabel = 'Presensi Kegiatan';

    protected static ?string $modelLabel = 'Presensi Kegiatan';

    protected static ?string $pluralModelLabel = 'PRESENSI KEGIATAN';

    protected static ?string $recordTitleAttribute = 'id';

    public static function form(Schema $schema): Schema
    {
        return PresensiKegiatanForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PresensiKegiatansTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPresensiKegiatans::route('/'),
            'create' => CreatePresensiKegiatan::route('/create'),
            'view' => ViewPresensiKegiatan::route('/{record}'),
            'edit' => EditPresensiKegiatan::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return MenuAccess::can(static::class);
    }
}
