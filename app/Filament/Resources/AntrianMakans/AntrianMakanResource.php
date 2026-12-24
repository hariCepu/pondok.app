<?php

namespace App\Filament\Resources\AntrianMakans;

use App\Filament\Resources\AntrianMakans\Pages\CreateAntrianMakan;
use App\Filament\Resources\AntrianMakans\Pages\EditAntrianMakan;
use App\Filament\Resources\AntrianMakans\Pages\ListAntrianMakans;
use App\Filament\Resources\AntrianMakans\Pages\ScanAntrianMakan;
use App\Filament\Resources\AntrianMakans\Pages\ViewAntrianMakan;
use App\Filament\Resources\AntrianMakans\Schemas\AntrianMakanForm;
use App\Filament\Resources\AntrianMakans\Schemas\AntrianMakanInfolist;
use App\Filament\Resources\AntrianMakans\Tables\AntrianMakansTable;
use App\Models\AntrianMakan;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class AntrianMakanResource extends Resource
{
    protected static ?string $model = AntrianMakan::class;

    protected static string|BackedEnum|null $navigationIcon =
        Heroicon::OutlinedQrCode;

    protected static string|\UnitEnum|null $navigationGroup =
        'MAKAN';

    protected static ?string $navigationLabel = 'Scan Makan';

    protected static ?string $modelLabel = 'Makan';

    protected static ?string $pluralModelLabel = 'MAKAN';

    protected static ?string $recordTitleAttribute = 'id';

    public static function form(Schema $schema): Schema
    {
        return AntrianMakanForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AntrianMakansTable::configure($table);
    }

    public static function infolist(Schema $schema): Schema
    {
        return AntrianMakanInfolist::configure($schema);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'scan' => ScanAntrianMakan::route('/'),
            'index' => ListAntrianMakans::route('/list'),
            'create' => CreateAntrianMakan::route('/create'),
            'view' => ViewAntrianMakan::route('/{record}'),
            'edit' => EditAntrianMakan::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return MenuAccess::can(static::class);
    }
}
