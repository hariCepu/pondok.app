<?php

namespace App\Filament\Resources\Perbengkelans;

use App\Filament\Resources\Perbengkelans\Pages\CreatePerbengkelan;
use App\Filament\Resources\Perbengkelans\Pages\EditPerbengkelan;
use App\Filament\Resources\Perbengkelans\Pages\ListPerbengkelans;
use App\Filament\Resources\Perbengkelans\Pages\ViewPerbengkelan;
use App\Filament\Resources\Perbengkelans\Schemas\PerbengkelanForm;
use App\Filament\Resources\Perbengkelans\Schemas\PerbengkelanInfolist;
use App\Filament\Resources\Perbengkelans\Tables\PerbengkelansTable;
use App\Models\Perbengkelan;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PerbengkelanResource extends Resource
{
    protected static ?string $model = Perbengkelan::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Bidang Bengkel & Sopir';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedWrench;

    protected static ?string $navigationLabel = 'Perbengkelan';

    protected static ?string $modelLabel = 'Perbengkelan';

    protected static ?string $pluralModelLabel = 'PERBENGKELAN';

    protected static ?string $recordTitleAttribute = 'uraian';

    protected static ?int $navigationSort = 10;

    public static function form(Schema $schema): Schema
    {
        return PerbengkelanForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return PerbengkelanInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PerbengkelansTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPerbengkelans::route('/'),
            'create' => CreatePerbengkelan::route('/create'),
            'view' => ViewPerbengkelan::route('/{record}'),
            'edit' => EditPerbengkelan::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return MenuAccess::can(static::class);
    }
}