<?php

namespace App\Filament\Resources\UkpPasienKesehatans;

use App\Filament\Resources\UkpPasienKesehatans\Pages\CreateUkpPasienKesehatan;
use App\Filament\Resources\UkpPasienKesehatans\Pages\EditUkpPasienKesehatan;
use App\Filament\Resources\UkpPasienKesehatans\Pages\ListUkpPasienKesehatans;
use App\Filament\Resources\UkpPasienKesehatans\Pages\ViewUkpPasienKesehatan;
use App\Filament\Resources\UkpPasienKesehatans\Schemas\UkpPasienKesehatanForm;
use App\Filament\Resources\UkpPasienKesehatans\Schemas\UkpPasienKesehatanInfolist;
use App\Filament\Resources\UkpPasienKesehatans\Tables\UkpPasienKesehatansTable;
use App\Models\UkpPasienKesehatan;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class UkpPasienKesehatanResource extends Resource
{
    protected static ?string $model = UkpPasienKesehatan::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Bidang Kesehatan';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static ?string $navigationLabel = 'Pasien UKP';

    protected static ?string $modelLabel = 'Pasien';

    protected static ?string $pluralModelLabel = 'PASIEN UKP';

    protected static ?string $recordTitleAttribute = 'nama_lengkap';

    public static function form(Schema $schema): Schema
    {
        return UkpPasienKesehatanForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return UkpPasienKesehatanInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UkpPasienKesehatansTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListUkpPasienKesehatans::route('/'),
            'create' => CreateUkpPasienKesehatan::route('/create'),
            'view' => ViewUkpPasienKesehatan::route('/{record}'),
            'edit' => EditUkpPasienKesehatan::route('/{record}/edit'),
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
