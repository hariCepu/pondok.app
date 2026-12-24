<?php

namespace App\Filament\Resources\UkpTransferObats;

use App\Filament\Resources\UkpTransferObats\Pages\CreateUkpTransferObat;
use App\Filament\Resources\UkpTransferObats\Pages\EditUkpTransferObat;
use App\Filament\Resources\UkpTransferObats\Pages\ListUkpTransferObats;
use App\Filament\Resources\UkpTransferObats\Pages\ViewUkpTransferObat;
use App\Filament\Resources\UkpTransferObats\Schemas\UkpTransferObatForm;
use App\Filament\Resources\UkpTransferObats\Schemas\UkpTransferObatInfolist;
use App\Filament\Resources\UkpTransferObats\Tables\UkpTransferObatsTable;
use App\Models\UkpTransferObat;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class UkpTransferObatResource extends Resource
{
    protected static ?string $model = UkpTransferObat::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Bidang Kesehatan';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowPath;

    protected static ?string $navigationLabel = 'Transfer Obat';

    protected static ?string $modelLabel = 'Transfer Obat';

    protected static ?string $pluralModelLabel = 'TRANSFER OBAT';

    public static function form(Schema $schema): Schema
    {
        return UkpTransferObatForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return UkpTransferObatInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UkpTransferObatsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListUkpTransferObats::route('/'),
            'view' => ViewUkpTransferObat::route('/{record}'),
            'create' => CreateUkpTransferObat::route('/create'),
            'edit' => EditUkpTransferObat::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return MenuAccess::can(static::class);
    }
}
