<?php

namespace App\Filament\Resources\UkpKasKecils;

use App\Filament\Resources\UkpKasKecils\Pages\CreateUkpKasKecil;
use App\Filament\Resources\UkpKasKecils\Pages\EditUkpKasKecil;
use App\Filament\Resources\UkpKasKecils\Pages\ListUkpKasKecils;
use App\Filament\Resources\UkpKasKecils\Pages\ViewUkpKasKecil;
use App\Filament\Resources\UkpKasKecils\Schemas\UkpKasKecilForm;
use App\Filament\Resources\UkpKasKecils\Schemas\UkpKasKecilInfolist;
use App\Filament\Resources\UkpKasKecils\Tables\UkpKasKecilsTable;
use App\Models\UkpKasKecil;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class UkpKasKecilResource extends Resource
{
    protected static ?string $model = UkpKasKecil::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Bidang Kesehatan';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBanknotes;

    protected static ?string $navigationLabel = 'Kas Kecil';

    protected static ?string $modelLabel = 'Kas Kecil';

    protected static ?string $pluralModelLabel = 'KAS KECIL';

    protected static ?string $recordTitleAttribute = 'keterangan';

    protected static ?int $navigationSort = 99;

    public static function form(Schema $schema): Schema
    {
        return UkpKasKecilForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return UkpKasKecilInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UkpKasKecilsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListUkpKasKecils::route('/'),
            'create' => CreateUkpKasKecil::route('/create'),
            'view' => ViewUkpKasKecil::route('/{record}'),
            'edit' => EditUkpKasKecil::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return MenuAccess::can(static::class);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->when(
                Filament::auth()->user()?->unit_ukp_id,
                fn ($q) => $q->where('ukp_kas_kecils.unit_ukp_id', Filament::auth()->user()->unit_ukp_id),
            )
            ->selectRaw(
                "ukp_kas_kecils.*, COALESCE(SUM(CASE WHEN ukp_kas_kecils.jenis = 'debit' THEN ukp_kas_kecils.nominal ELSE -ukp_kas_kecils.nominal END) OVER (ORDER BY ukp_kas_kecils.tanggal, ukp_kas_kecils.id), 0) AS saldo"
            );
    }
}