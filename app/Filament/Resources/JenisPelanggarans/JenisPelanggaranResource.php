<?php

namespace App\Filament\Resources\JenisPelanggarans;

use App\Filament\Resources\JenisPelanggarans\Pages\CreateJenisPelanggaran;
use App\Filament\Resources\JenisPelanggarans\Pages\EditJenisPelanggaran;
use App\Filament\Resources\JenisPelanggarans\Pages\ListJenisPelanggarans;
use App\Filament\Resources\JenisPelanggarans\Pages\ViewJenisPelanggaran;
use App\Filament\Resources\JenisPelanggarans\Schemas\JenisPelanggaranForm;
use App\Filament\Resources\JenisPelanggarans\Tables\JenisPelanggaransTable;
use App\Models\JenisPelanggaran;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class JenisPelanggaranResource extends Resource
{
    protected static ?string $model = JenisPelanggaran::class;

    protected static string|BackedEnum|null $navigationIcon =
        Heroicon::OutlinedExclamationTriangle;

    protected static string|\UnitEnum|null $navigationGroup =
        'Monitoring Kegiatan';

    protected static ?string $navigationLabel = 'Jenis Pelanggaran';

    protected static ?string $modelLabel = 'Jenis Pelanggaran';

    protected static ?string $pluralModelLabel = 'JENIS PELANGGARAN';

    protected static ?string $recordTitleAttribute = 'nama';

    public static function form(Schema $schema): Schema
    {
        return JenisPelanggaranForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return JenisPelanggaransTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListJenisPelanggarans::route('/'),
            'create' => CreateJenisPelanggaran::route('/create'),
            'view' => ViewJenisPelanggaran::route('/{record}'),
            'edit' => EditJenisPelanggaran::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return MenuAccess::can(static::class);
    }
}
