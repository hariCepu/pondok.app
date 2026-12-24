<?php

namespace App\Filament\Resources\UkpJenisPasiens;

use App\Filament\Resources\UkpJenisPasiens\Pages\CreateUkpJenisPasien;
use App\Filament\Resources\UkpJenisPasiens\Pages\EditUkpJenisPasien;
use App\Filament\Resources\UkpJenisPasiens\Pages\ListUkpJenisPasiens;
use App\Filament\Resources\UkpJenisPasiens\Pages\ViewUkpJenisPasien;
use App\Filament\Resources\UkpJenisPasiens\Schemas\UkpJenisPasienForm;
use App\Filament\Resources\UkpJenisPasiens\Schemas\UkpJenisPasienInfolist;
use App\Filament\Resources\UkpJenisPasiens\Tables\UkpJenisPasiensTable;
use App\Models\UkpJenisPasien;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class UkpJenisPasienResource extends Resource
{
    protected static ?string $model = UkpJenisPasien::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Bidang Kesehatan';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedListBullet;

    protected static ?string $navigationLabel = 'Jenis Pasien';

    protected static ?string $modelLabel = 'Jenis Pasien';

    protected static ?string $pluralModelLabel = 'JENIS PASIEN';

    protected static ?string $recordTitleAttribute = 'nama';

    protected static ?int $navigationSort = 9;

    public static function form(Schema $schema): Schema
    {
        return UkpJenisPasienForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return UkpJenisPasienInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UkpJenisPasiensTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListUkpJenisPasiens::route('/'),
            'create' => CreateUkpJenisPasien::route('/create'),
            'view' => ViewUkpJenisPasien::route('/{record}'),
            'edit' => EditUkpJenisPasien::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return MenuAccess::can(static::class);
    }
}