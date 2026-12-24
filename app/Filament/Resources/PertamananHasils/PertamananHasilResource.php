<?php

namespace App\Filament\Resources\PertamananHasils;

use App\Filament\Resources\PertamananHasils\Pages\CreatePertamananHasil;
use App\Filament\Resources\PertamananHasils\Pages\EditPertamananHasil;
use App\Filament\Resources\PertamananHasils\Pages\ListPertamananHasils;
use App\Filament\Resources\PertamananHasils\Pages\ViewPertamananHasil;
use App\Filament\Resources\PertamananHasils\Schemas\PertamananHasilForm;
use App\Filament\Resources\PertamananHasils\Schemas\PertamananHasilInfolist;
use App\Filament\Resources\PertamananHasils\Tables\PertamananHasilsTable;
use App\Models\PertamananHasil;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PertamananHasilResource extends Resource
{
    protected static ?string $model = PertamananHasil::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Bidang Pertamanan & Green House';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShoppingBag;

    protected static ?string $navigationLabel = 'Hasil Green House';

    protected static ?string $modelLabel = 'Hasil Green House';

    protected static ?string $pluralModelLabel = 'HASIL GREEN HOUSE';

    protected static ?string $recordTitleAttribute = 'nama_hasil';

    protected static ?int $navigationSort = 12;

    public static function form(Schema $schema): Schema
    {
        return PertamananHasilForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return PertamananHasilInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PertamananHasilsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPertamananHasils::route('/'),
            'create' => CreatePertamananHasil::route('/create'),
            'view' => ViewPertamananHasil::route('/{record}'),
            'edit' => EditPertamananHasil::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return MenuAccess::can(static::class);
    }
}
