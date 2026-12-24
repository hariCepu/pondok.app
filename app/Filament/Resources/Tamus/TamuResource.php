<?php

namespace App\Filament\Resources\Tamus;

use App\Filament\Resources\Tamus\Pages\CreateTamu;
use App\Filament\Resources\Tamus\Pages\EditTamu;
use App\Filament\Resources\Tamus\Pages\ListTamus;
use App\Filament\Resources\Tamus\Pages\ScanQrcode;
use App\Filament\Resources\Tamus\Pages\ViewTamu;
use App\Filament\Resources\Tamus\Schemas\TamuForm;
use App\Filament\Resources\Tamus\Schemas\TamuInfolist;
use App\Filament\Resources\Tamus\Tables\TamusTable;
use App\Models\Tamu;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class TamuResource extends Resource
{
    protected static ?string $model = Tamu::class;

    protected static string|BackedEnum|null $navigationIcon =
        Heroicon::OutlinedArrowRightEndOnRectangle;

    protected static string|\UnitEnum|null $navigationGroup =
        'PENGUNJUNG';

    protected static ?string $navigationLabel = 'DATA KUNJUNGAN TAMU';

    protected static ?string $modelLabel = 'Tamu';

    protected static ?string $pluralModelLabel = 'DATA KUNJUNGAN TAMU';

    protected static ?string $recordTitleAttribute = 'nama_tamu';

    public static function form(Schema $schema): Schema
    {
        return TamuForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TamusTable::configure($table);
    }

    public static function infolist(Schema $schema): Schema
    {
        return TamuInfolist::configure($schema);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTamus::route('/'),
            'create' => CreateTamu::route('/create'),
            'scan' => ScanQrcode::route('/scan'),
            'view' => ViewTamu::route('/{record}'),
            'edit' => EditTamu::route('/{record}/edit'),
        ];
    }

    public static function getNavigationItems(): array
    {
        return [
            ...parent::getNavigationItems(),
            ...ScanQrcode::getNavigationItems(),
        ];
    }

    public static function canViewAny(): bool
    {
        return MenuAccess::can(static::class);
    }
}
