<?php

namespace App\Filament\Resources\UkpRujukans;

use App\Filament\Resources\UkpRujukans\Pages\CreateUkpRujukan;
use App\Filament\Resources\UkpRujukans\Pages\EditUkpRujukan;
use App\Filament\Resources\UkpRujukans\Pages\ListUkpRujukans;
use App\Filament\Resources\UkpRujukans\Pages\ViewUkpRujukan;
use App\Filament\Resources\UkpRujukans\Schemas\UkpRujukanForm;
use App\Filament\Resources\UkpRujukans\Schemas\UkpRujukanInfolist;
use App\Filament\Resources\UkpRujukans\Tables\UkpRujukansTable;
use App\Models\UkpRujukan;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class UkpRujukanResource extends Resource
{
    protected static ?string $model = UkpRujukan::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Bidang Kesehatan';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTruck;

    protected static ?string $navigationLabel = 'Rujukan Rumah Sakit';

    protected static ?string $modelLabel = 'Rujukan';

    protected static ?string $pluralModelLabel = 'RUJUKAN RUMAH SAKIT';

    protected static ?string $recordTitleAttribute = 'id';

    public static function form(Schema $schema): Schema
    {
        return UkpRujukanForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return UkpRujukanInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UkpRujukansTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListUkpRujukans::route('/'),
            'create' => CreateUkpRujukan::route('/create'),
            'view' => ViewUkpRujukan::route('/{record}'),
            'edit' => EditUkpRujukan::route('/{record}/edit'),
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
                \Filament\Facades\Filament::auth()->user()?->unit_ukp_id,
                fn ($q) => $q->where('unit_ukp_id', \Filament\Facades\Filament::auth()->user()->unit_ukp_id),
            );
    }
}