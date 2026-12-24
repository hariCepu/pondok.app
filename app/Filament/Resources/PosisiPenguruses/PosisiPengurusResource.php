<?php

namespace App\Filament\Resources\PosisiPenguruses;

use App\Filament\Resources\PosisiPenguruses\Pages\CreatePosisiPengurus;
use App\Filament\Resources\PosisiPenguruses\Pages\EditPosisiPengurus;
use App\Filament\Resources\PosisiPenguruses\Pages\ListPosisiPenguruses;
use App\Filament\Resources\PosisiPenguruses\Pages\ViewPosisiPengurus;
use App\Filament\Resources\PosisiPenguruses\Schemas\PosisiPengurusForm;
use App\Filament\Resources\PosisiPenguruses\Schemas\PosisiPengurusInfolist;
use App\Filament\Resources\PosisiPenguruses\Tables\PosisiPengurusesTable;
use App\Models\PosisiPengurus;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PosisiPengurusResource extends Resource
{
    protected static ?string $model = PosisiPengurus::class;

    protected static string|\UnitEnum|null $navigationGroup = 'MASTER DATA';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static ?string $navigationLabel = 'Posisi Pengurus';

    protected static ?string $modelLabel = 'Posisi Pengurus';

    protected static ?string $pluralModelLabel = 'POSISI PENGURUS';

    protected static ?string $recordTitleAttribute = 'nama';

    protected static ?int $navigationSort = 11;

    public static function form(Schema $schema): Schema
    {
        return PosisiPengurusForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return PosisiPengurusInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PosisiPengurusesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPosisiPenguruses::route('/'),
            'create' => CreatePosisiPengurus::route('/create'),
            'view' => ViewPosisiPengurus::route('/{record}'),
            'edit' => EditPosisiPengurus::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return MenuAccess::can(static::class);
    }
}