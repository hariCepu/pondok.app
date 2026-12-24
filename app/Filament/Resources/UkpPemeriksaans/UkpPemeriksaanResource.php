<?php

namespace App\Filament\Resources\UkpPemeriksaans;

use App\Filament\Resources\UkpPemeriksaans\Pages\CreateUkpPemeriksaan;
use App\Filament\Resources\UkpPemeriksaans\Pages\EditUkpPemeriksaan;
use App\Filament\Resources\UkpPemeriksaans\Pages\ListUkpPemeriksaans;
use App\Filament\Resources\UkpPemeriksaans\Pages\ViewUkpPemeriksaan;
use App\Filament\Resources\UkpPemeriksaans\Schemas\UkpPemeriksaanForm;
use App\Filament\Resources\UkpPemeriksaans\Schemas\UkpPemeriksaanInfolist;
use App\Filament\Resources\UkpPemeriksaans\Tables\UkpPemeriksaansTable;
use App\Models\UkpPemeriksaan;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class UkpPemeriksaanResource extends Resource
{
    protected static ?string $model = UkpPemeriksaan::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Bidang Kesehatan';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentCheck;

    protected static ?string $navigationLabel = 'Pemeriksaan';

    protected static ?string $modelLabel = 'Pemeriksaan';

    protected static ?string $pluralModelLabel = 'PEMERIKSAAN';

    protected static ?string $recordTitleAttribute = 'diagnosis';

    public static function form(Schema $schema): Schema
    {
        return UkpPemeriksaanForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return UkpPemeriksaanInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UkpPemeriksaansTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListUkpPemeriksaans::route('/'),
            'create' => CreateUkpPemeriksaan::route('/create'),
            'view' => ViewUkpPemeriksaan::route('/{record}'),
            'edit' => EditUkpPemeriksaan::route('/{record}/edit'),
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
