<?php

namespace App\Filament\Resources\PemakaianKendaraans;

use App\Filament\Resources\PemakaianKendaraans\Pages\CreatePemakaianKendaraan;
use App\Filament\Resources\PemakaianKendaraans\Pages\EditPemakaianKendaraan;
use App\Filament\Resources\PemakaianKendaraans\Pages\ListPemakaianKendaraans;
use App\Filament\Resources\PemakaianKendaraans\Pages\ViewPemakaianKendaraan;
use App\Filament\Resources\PemakaianKendaraans\Schemas\PemakaianKendaraanForm;
use App\Filament\Resources\PemakaianKendaraans\Schemas\PemakaianKendaraanInfolist;
use App\Filament\Resources\PemakaianKendaraans\Tables\PemakaianKendaraansTable;
use App\Models\PemakaianKendaraan;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PemakaianKendaraanResource extends Resource
{
    protected static ?string $model = PemakaianKendaraan::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Bidang Bengkel & Sopir';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMap;

    protected static ?string $navigationLabel = 'Pemakaian Kendaraan';

    protected static ?string $modelLabel = 'Pemakaian Kendaraan';

    protected static ?string $pluralModelLabel = 'PEMAKAIAN KENDARAAN';

    protected static ?string $recordTitleAttribute = 'keperluan';

    protected static ?int $navigationSort = 12;

    public static function form(Schema $schema): Schema
    {
        return PemakaianKendaraanForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return PemakaianKendaraanInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PemakaianKendaraansTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPemakaianKendaraans::route('/'),
            'create' => CreatePemakaianKendaraan::route('/create'),
            'view' => ViewPemakaianKendaraan::route('/{record}'),
            'edit' => EditPemakaianKendaraan::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return MenuAccess::can(static::class);
    }
}