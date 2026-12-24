<?php

namespace App\Filament\Resources\Pembinaans;

use App\Filament\Resources\Pembinaans\Pages\CreatePembinaan;
use App\Filament\Resources\Pembinaans\Pages\EditPembinaan;
use App\Filament\Resources\Pembinaans\Pages\ListPembinaans;
use App\Filament\Resources\Pembinaans\Pages\ViewPembinaan;
use App\Filament\Resources\Pembinaans\Schemas\PembinaanForm;
use App\Filament\Resources\Pembinaans\Tables\PembinaansTable;
use App\Models\Pembinaan;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PembinaanResource extends Resource
{
    protected static ?string $model = Pembinaan::class;

    protected static string|BackedEnum|null $navigationIcon =
        Heroicon::OutlinedHeart;

    protected static string|\UnitEnum|null $navigationGroup =
        'Monitoring Kegiatan';

    protected static ?string $navigationLabel = 'Pembinaan / Kafarah';

    protected static ?string $modelLabel = 'Pembinaan / Kafarah';

    protected static ?string $pluralModelLabel = 'PEMBINAAN / KAFARAH';

    protected static ?string $recordTitleAttribute = 'id';

    public static function form(Schema $schema): Schema
    {
        return PembinaanForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PembinaansTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPembinaans::route('/'),
            'create' => CreatePembinaan::route('/create'),
            'view' => ViewPembinaan::route('/{record}'),
            'edit' => EditPembinaan::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return MenuAccess::can(static::class);
    }
}
