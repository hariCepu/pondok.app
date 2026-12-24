<?php

namespace App\Filament\Resources\UkpKamars;

use App\Filament\Resources\UkpKamars\Pages\CreateUkpKamar;
use App\Filament\Resources\UkpKamars\Pages\EditUkpKamar;
use App\Filament\Resources\UkpKamars\Pages\ListUkpKamars;
use App\Filament\Resources\UkpKamars\Pages\ViewUkpKamar;
use App\Filament\Resources\UkpKamars\Schemas\UkpKamarForm;
use App\Filament\Resources\UkpKamars\Schemas\UkpKamarInfolist;
use App\Filament\Resources\UkpKamars\Tables\UkpKamarsTable;
use App\Models\UkpKamar;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class UkpKamarResource extends Resource
{
    protected static ?string $model = UkpKamar::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Bidang Kesehatan';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHomeModern;

    protected static ?string $navigationLabel = 'Kamar & Bed UKP';

    protected static ?string $modelLabel = 'Kamar';

    protected static ?string $pluralModelLabel = 'KAMAR & BED UKP';

    protected static ?string $recordTitleAttribute = 'nama_kamar';

    public static function form(Schema $schema): Schema
    {
        return UkpKamarForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return UkpKamarInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UkpKamarsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListUkpKamars::route('/'),
            'create' => CreateUkpKamar::route('/create'),
            'view' => ViewUkpKamar::route('/{record}'),
            'edit' => EditUkpKamar::route('/{record}/edit'),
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