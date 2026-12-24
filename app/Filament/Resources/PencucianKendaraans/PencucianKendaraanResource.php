<?php

namespace App\Filament\Resources\PencucianKendaraans;

use App\Filament\Resources\PencucianKendaraans\Pages\CreatePencucianKendaraan;
use App\Filament\Resources\PencucianKendaraans\Pages\EditPencucianKendaraan;
use App\Filament\Resources\PencucianKendaraans\Pages\ListPencucianKendaraans;
use App\Filament\Resources\PencucianKendaraans\Pages\ViewPencucianKendaraan;
use App\Filament\Resources\PencucianKendaraans\Schemas\PencucianKendaraanForm;
use App\Filament\Resources\PencucianKendaraans\Schemas\PencucianKendaraanInfolist;
use App\Filament\Resources\PencucianKendaraans\Tables\PencucianKendaraansTable;
use App\Models\PencucianKendaraan;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PencucianKendaraanResource extends Resource
{
    protected static ?string $model = PencucianKendaraan::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Bidang Bengkel & Sopir';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSparkles;

    protected static ?string $navigationLabel = 'Pencucian Kendaraan';

    protected static ?string $modelLabel = 'Pencucian Kendaraan';

    protected static ?string $pluralModelLabel = 'PENCUCIAN KENDARAAN';

    protected static ?string $recordTitleAttribute = 'nama_tempat_cuci';

    protected static ?int $navigationSort = 13;

    public static function form(Schema $schema): Schema
    {
        return PencucianKendaraanForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return PencucianKendaraanInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PencucianKendaraansTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPencucianKendaraans::route('/'),
            'create' => CreatePencucianKendaraan::route('/create'),
            'view' => ViewPencucianKendaraan::route('/{record}'),
            'edit' => EditPencucianKendaraan::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return MenuAccess::can(static::class);
    }
}