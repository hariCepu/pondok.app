<?php

namespace App\Filament\Resources\TamuRombongans;

use App\Filament\Resources\TamuRombongans\Pages\CreateTamuRombongan;
use App\Filament\Resources\TamuRombongans\Pages\EditTamuRombongan;
use App\Filament\Resources\TamuRombongans\Pages\ListTamuRombongans;
use App\Filament\Resources\TamuRombongans\Pages\ViewTamuRombongan;
use App\Filament\Resources\TamuRombongans\Schemas\TamuRombonganForm;
use App\Filament\Resources\TamuRombongans\Schemas\TamuRombonganInfolist;
use App\Filament\Resources\TamuRombongans\Tables\TamuRombongansTable;
use App\Models\TamuRombongan;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class TamuRombonganResource extends Resource
{
    protected static ?string $model = TamuRombongan::class;

    protected static ?string $navigationLabel = 'PENERIMAAN TAMU';

    protected static ?string $modelLabel = 'PENERIMAAN TAMU';

    protected static ?string $pluralModelLabel = 'PENERIMAAN TAMU';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static string|\UnitEnum|null $navigationGroup = 'PENGUNJUNG';

    protected static ?string $recordTitleAttribute = 'nama_rombongan';

    public static function form(Schema $schema): Schema
    {
        return TamuRombonganForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return TamuRombonganInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TamuRombongansTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTamuRombongans::route('/'),
            'create' => CreateTamuRombongan::route('/create'),
            'view' => ViewTamuRombongan::route('/{record}'),
            'edit' => EditTamuRombongan::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return MenuAccess::can(static::class);
    }
}
