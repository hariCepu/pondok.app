<?php

namespace App\Filament\Resources\PertamananKasKecils;

use App\Filament\Resources\PertamananKasKecils\Pages\CreatePertamananKasKecil;
use App\Filament\Resources\PertamananKasKecils\Pages\EditPertamananKasKecil;
use App\Filament\Resources\PertamananKasKecils\Pages\ListPertamananKasKecils;
use App\Filament\Resources\PertamananKasKecils\Pages\ViewPertamananKasKecil;
use App\Filament\Resources\PertamananKasKecils\Schemas\PertamananKasKecilForm;
use App\Filament\Resources\PertamananKasKecils\Schemas\PertamananKasKecilInfolist;
use App\Filament\Resources\PertamananKasKecils\Tables\PertamananKasKecilsTable;
use App\Models\PertamananKasKecil;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PertamananKasKecilResource extends Resource
{
    protected static ?string $model = PertamananKasKecil::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Bidang Pertamanan & Green House';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBanknotes;

    protected static ?string $navigationLabel = 'Kas Kecil Pertamanan';

    protected static ?string $modelLabel = 'Kas Kecil Pertamanan';

    protected static ?string $pluralModelLabel = 'KAS KECIL PERTAMANAN';

    protected static ?string $recordTitleAttribute = 'keterangan';

    protected static ?int $navigationSort = 99;

    public static function form(Schema $schema): Schema
    {
        return PertamananKasKecilForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return PertamananKasKecilInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PertamananKasKecilsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPertamananKasKecils::route('/'),
            'create' => CreatePertamananKasKecil::route('/create'),
            'view' => ViewPertamananKasKecil::route('/{record}'),
            'edit' => EditPertamananKasKecil::route('/{record}/edit'),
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
                "pertamanan_kas_kecils.*, COALESCE(SUM(CASE WHEN pertamanan_kas_kecils.jenis = 'debit' THEN pertamanan_kas_kecils.nominal ELSE -pertamanan_kas_kecils.nominal END) OVER (ORDER BY pertamanan_kas_kecils.tanggal, pertamanan_kas_kecils.id), 0) AS saldo"
            );
    }
}
