<?php

namespace App\Filament\Resources\BjsKasKecils;

use App\Filament\Resources\BjsKasKecils\Pages\CreateBjsKasKecil;
use App\Filament\Resources\BjsKasKecils\Pages\EditBjsKasKecil;
use App\Filament\Resources\BjsKasKecils\Pages\ListBjsKasKecils;
use App\Filament\Resources\BjsKasKecils\Pages\ViewBjsKasKecil;
use App\Filament\Resources\BjsKasKecils\Schemas\BjsKasKecilForm;
use App\Filament\Resources\BjsKasKecils\Schemas\BjsKasKecilInfolist;
use App\Filament\Resources\BjsKasKecils\Tables\BjsKasKecilsTable;
use App\Models\BjsKasKecil;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class BjsKasKecilResource extends Resource
{
    protected static ?string $model = BjsKasKecil::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Bidang Bengkel & Sopir';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBanknotes;

    protected static ?string $navigationLabel = 'Kas Kecil Bengkel';

    protected static ?string $modelLabel = 'Kas Kecil Bengkel';

    protected static ?string $pluralModelLabel = 'KAS KECIL BENGKEL';

    protected static ?string $recordTitleAttribute = 'keterangan';

    protected static ?int $navigationSort = 99;

    public static function form(Schema $schema): Schema
    {
        return BjsKasKecilForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return BjsKasKecilInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BjsKasKecilsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBjsKasKecils::route('/'),
            'create' => CreateBjsKasKecil::route('/create'),
            'view' => ViewBjsKasKecil::route('/{record}'),
            'edit' => EditBjsKasKecil::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return MenuAccess::can(static::class);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->selectRaw(
                "bjs_kas_kecils.*, COALESCE(SUM(CASE WHEN bjs_kas_kecils.jenis = 'debit' THEN bjs_kas_kecils.nominal ELSE -bjs_kas_kecils.nominal END) OVER (ORDER BY bjs_kas_kecils.tanggal, bjs_kas_kecils.id), 0) AS saldo"
            );
    }
}