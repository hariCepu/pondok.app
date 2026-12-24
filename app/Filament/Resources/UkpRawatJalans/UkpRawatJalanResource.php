<?php

namespace App\Filament\Resources\UkpRawatJalans;

use App\Filament\Resources\UkpRawatJalans\Pages\CreateUkpRawatJalan;
use App\Filament\Resources\UkpRawatJalans\Pages\EditUkpRawatJalan;
use App\Filament\Resources\UkpRawatJalans\Pages\ListUkpRawatJalans;
use App\Filament\Resources\UkpRawatJalans\Pages\ViewUkpRawatJalan;
use App\Filament\Resources\UkpRawatJalans\Schemas\UkpRawatJalanForm;
use App\Filament\Resources\UkpRawatJalans\Schemas\UkpRawatJalanInfolist;
use App\Filament\Resources\UkpRawatJalans\Tables\UkpRawatJalansTable;
use App\Models\UkpRawatJalan;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class UkpRawatJalanResource extends Resource
{
    protected static ?string $model = UkpRawatJalan::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Bidang Kesehatan';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentCheck;

    protected static ?string $navigationLabel = 'Rawat Jalan';

    protected static ?string $modelLabel = 'Rawat Jalan';

    protected static ?string $pluralModelLabel = 'RAWAT JALAN';

    protected static ?string $recordTitleAttribute = 'id';

    public static function form(Schema $schema): Schema
    {
        return UkpRawatJalanForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return UkpRawatJalanInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UkpRawatJalansTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListUkpRawatJalans::route('/'),
            'create' => CreateUkpRawatJalan::route('/create'),
            'view' => ViewUkpRawatJalan::route('/{record}'),
            'edit' => EditUkpRawatJalan::route('/{record}/edit'),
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