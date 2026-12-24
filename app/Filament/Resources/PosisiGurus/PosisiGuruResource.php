<?php

namespace App\Filament\Resources\PosisiGurus;

use App\Filament\Resources\PosisiGurus\Pages\CreatePosisiGuru;
use App\Filament\Resources\PosisiGurus\Pages\EditPosisiGuru;
use App\Filament\Resources\PosisiGurus\Pages\ListPosisiGurus;
use App\Filament\Resources\PosisiGurus\Pages\ViewPosisiGuru;
use App\Filament\Resources\PosisiGurus\Schemas\PosisiGuruForm;
use App\Filament\Resources\PosisiGurus\Schemas\PosisiGuruInfolist;
use App\Filament\Resources\PosisiGurus\Tables\PosisiGurusTable;
use App\Models\PosisiGuru;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PosisiGuruResource extends Resource
{
    protected static ?string $model = PosisiGuru::class;

    protected static string|\UnitEnum|null $navigationGroup = 'MASTER DATA';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCheckBadge;

    protected static ?string $navigationLabel = 'Posisi Guru';

    protected static ?string $modelLabel = 'Posisi Guru';

    protected static ?string $pluralModelLabel = 'POSISI GURU';

    protected static ?string $recordTitleAttribute = 'nama';

    protected static ?int $navigationSort = 10;

    public static function form(Schema $schema): Schema
    {
        return PosisiGuruForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return PosisiGuruInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PosisiGurusTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPosisiGurus::route('/'),
            'create' => CreatePosisiGuru::route('/create'),
            'view' => ViewPosisiGuru::route('/{record}'),
            'edit' => EditPosisiGuru::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return MenuAccess::can(static::class);
    }
}