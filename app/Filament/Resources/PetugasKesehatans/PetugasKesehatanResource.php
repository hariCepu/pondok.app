<?php

namespace App\Filament\Resources\PetugasKesehatans;

use App\Filament\Resources\PetugasKesehatans\Pages\ListPetugasKesehatans;
use App\Filament\Resources\PetugasKesehatans\Tables\PetugasKesehatansTable;
use App\Models\Guru;
use App\Models\PosisiGuru;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PetugasKesehatanResource extends Resource
{
    protected static ?string $model = Guru::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Bidang Kesehatan';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShieldCheck;

    protected static ?string $navigationLabel = 'Petugas Kesehatan';

    protected static ?string $modelLabel = 'Petugas Kesehatan';

    protected static ?string $pluralModelLabel = 'PETUGAS KESEHATAN';

    protected static ?string $recordTitleAttribute = 'nama';

    protected static ?int $navigationSort = 8;

    /**
     * Hanya guru berposisi Petugas Kesehatan.
     */
    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return Guru::query()
            ->whereHas('posisis', fn ($q) => $q->where('kode', PosisiGuru::KODE_PETUGAS_KESEHATAN))
            ->orderBy('nama');
    }

    public static function table(Table $table): Table
    {
        return PetugasKesehatansTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPetugasKesehatans::route('/'),
        ];
    }

    public static function canViewAny(): bool
    {
        return MenuAccess::can(static::class);
    }
}