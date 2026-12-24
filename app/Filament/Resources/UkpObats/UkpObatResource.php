<?php

namespace App\Filament\Resources\UkpObats;

use App\Filament\Resources\UkpObats\Pages\CreateUkpObat;
use App\Filament\Resources\UkpObats\Pages\EditUkpObat;
use App\Filament\Resources\UkpObats\Pages\ListUkpObats;
use App\Filament\Resources\UkpObats\Pages\ViewUkpObat;
use App\Filament\Resources\UkpObats\Schemas\UkpObatForm;
use App\Filament\Resources\UkpObats\Schemas\UkpObatInfolist;
use App\Filament\Resources\UkpObats\Tables\UkpObatsTable;
use App\Models\UkpObat;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class UkpObatResource extends Resource
{
    protected static ?string $model = UkpObat::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Bidang Kesehatan';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquares2x2;

    protected static ?string $navigationLabel = 'Master Obat';

    protected static ?string $modelLabel = 'Obat';

    protected static ?string $pluralModelLabel = 'MASTER OBAT';

    protected static ?string $recordTitleAttribute = 'nama';

    public static function form(Schema $schema): Schema
    {
        return UkpObatForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return UkpObatInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UkpObatsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListUkpObats::route('/'),
            'create' => CreateUkpObat::route('/create'),
            'view' => ViewUkpObat::route('/{record}'),
            'edit' => EditUkpObat::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return MenuAccess::can(static::class);
    }

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::getEloquentQuery()
            ->when(
                Filament::auth()->user()?->unit_ukp_id,
                fn ($q) => $q->where('unit_ukp_id', Filament::auth()->user()->unit_ukp_id),
            );
    }
}
