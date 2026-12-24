<?php

namespace App\Filament\Resources\JadwalKegiatans;

use App\Filament\Resources\JadwalKegiatans\Pages\CreateJadwalKegiatan;
use App\Filament\Resources\JadwalKegiatans\Pages\EditJadwalKegiatan;
use App\Filament\Resources\JadwalKegiatans\Pages\ListJadwalKegiatans;
use App\Filament\Resources\JadwalKegiatans\Pages\ViewJadwalKegiatan;
use App\Filament\Resources\JadwalKegiatans\Schemas\JadwalKegiatanForm;
use App\Filament\Resources\JadwalKegiatans\Tables\JadwalKegiatansTable;
use App\Models\JadwalKegiatan;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class JadwalKegiatanResource extends Resource
{
    protected static ?string $model = JadwalKegiatan::class;

    protected static string|BackedEnum|null $navigationIcon =
        Heroicon::OutlinedClock;

    protected static string|\UnitEnum|null $navigationGroup =
        'Monitoring Kegiatan';

    protected static ?string $navigationLabel = 'Jadwal Kegiatan';

    protected static ?string $modelLabel = 'Jadwal Kegiatan';

    protected static ?string $pluralModelLabel = 'JADWAL KEGIATAN';

    protected static ?string $recordTitleAttribute = 'id';

    public static function form(Schema $schema): Schema
    {
        return JadwalKegiatanForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return JadwalKegiatansTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListJadwalKegiatans::route('/'),
            'create' => CreateJadwalKegiatan::route('/create'),
            'view' => ViewJadwalKegiatan::route('/{record}'),
            'edit' => EditJadwalKegiatan::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return MenuAccess::can(static::class);
    }
}
