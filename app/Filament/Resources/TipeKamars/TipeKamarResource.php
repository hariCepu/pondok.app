<?php

namespace App\Filament\Resources\TipeKamars;

use App\Filament\Resources\TipeKamars\Pages\CreateTipeKamar;
use App\Filament\Resources\TipeKamars\Pages\EditTipeKamar;
use App\Filament\Resources\TipeKamars\Pages\ListTipeKamars;
use App\Filament\Resources\TipeKamars\Pages\ViewTipeKamar;
use App\Filament\Resources\TipeKamars\Schemas\TipeKamarForm;
use App\Filament\Resources\TipeKamars\Schemas\TipeKamarInfolist;
use App\Filament\Resources\TipeKamars\Tables\TipeKamarsTable;
use App\Models\TipeKamar;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class TipeKamarResource extends Resource
{
    protected static ?string $model = TipeKamar::class;

    protected static ?string $navigationLabel = 'TIPE KAMAR';

    protected static ?string $modelLabel = 'TIPE KAMAR';

    protected static ?string $pluralModelLabel = 'TIPE KAMAR';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|\UnitEnum|null $navigationGroup = 'MASTER DATA';

    protected static ?string $recordTitleAttribute = 'nama';

    public static function form(Schema $schema): Schema
    {
        return TipeKamarForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return TipeKamarInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TipeKamarsTable::configure($table);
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
            'index' => ListTipeKamars::route('/'),
            'create' => CreateTipeKamar::route('/create'),
            'view' => ViewTipeKamar::route('/{record}'),
            'edit' => EditTipeKamar::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return MenuAccess::can(static::class);
    }
}
