<?php

namespace App\Filament\Resources\JadwalMakans;

use App\Filament\Resources\JadwalMakans\Pages\CreateJadwalMakan;
use App\Filament\Resources\JadwalMakans\Pages\EditJadwalMakan;
use App\Filament\Resources\JadwalMakans\Pages\ListJadwalMakans;
use App\Filament\Resources\JadwalMakans\Pages\ViewJadwalMakan;
use App\Filament\Resources\JadwalMakans\Schemas\JadwalMakanForm;
use App\Filament\Resources\JadwalMakans\Tables\JadwalMakansTable;
use App\Models\JadwalMakan;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class JadwalMakanResource extends Resource
{
    protected static ?string $model = JadwalMakan::class;

    protected static string|BackedEnum|null $navigationIcon =
        Heroicon::OutlinedClock;

    protected static string|\UnitEnum|null $navigationGroup =
        'MAKAN';

    protected static ?string $navigationLabel = 'Jadwal Makan';

    protected static ?string $modelLabel = 'Jadwal Makan';

    protected static ?string $pluralModelLabel = 'JADWAL MAKAN';

    protected static ?string $recordTitleAttribute = 'nama';

    public static function form(Schema $schema): Schema
    {
        return JadwalMakanForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return JadwalMakansTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListJadwalMakans::route('/'),
            'create' => CreateJadwalMakan::route('/create'),
            'view' => ViewJadwalMakan::route('/{record}'),
            'edit' => EditJadwalMakan::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return MenuAccess::can(static::class);
    }
}
