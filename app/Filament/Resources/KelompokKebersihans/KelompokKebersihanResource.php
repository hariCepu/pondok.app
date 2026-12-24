<?php

namespace App\Filament\Resources\KelompokKebersihans;

use App\Filament\Resources\KelompokKebersihans\Pages\CreateKelompokKebersihan;
use App\Filament\Resources\KelompokKebersihans\Pages\EditKelompokKebersihan;
use App\Filament\Resources\KelompokKebersihans\Pages\ListKelompokKebersihans;
use App\Filament\Resources\KelompokKebersihans\Pages\ViewKelompokKebersihan;
use App\Filament\Resources\KelompokKebersihans\Schemas\KelompokKebersihanForm;
use App\Filament\Resources\KelompokKebersihans\Schemas\KelompokKebersihanInfolist;
use App\Filament\Resources\KelompokKebersihans\Tables\KelompokKebersihansTable;
use App\Models\KelompokKebersihan;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class KelompokKebersihanResource extends Resource
{
    protected static ?string $model = KelompokKebersihan::class;

    protected static ?string $navigationLabel = 'KELOMPOK KEBERSIHAN';

    protected static ?string $modelLabel = 'KELOMPOK KEBERSIHAN';

    protected static ?string $pluralModelLabel = 'KELOMPOK KEBERSIHAN';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentCheck;

    protected static string|\UnitEnum|null $navigationGroup = 'KEBERSIHAN';

    protected static ?string $recordTitleAttribute = 'nama';

    public static function form(Schema $schema): Schema
    {
        return KelompokKebersihanForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return KelompokKebersihanInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return KelompokKebersihansTable::configure($table);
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
            'index' => ListKelompokKebersihans::route('/'),
            'create' => CreateKelompokKebersihan::route('/create'),
            'view' => ViewKelompokKebersihan::route('/{record}'),
            'edit' => EditKelompokKebersihan::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return MenuAccess::can(static::class);
    }
}
