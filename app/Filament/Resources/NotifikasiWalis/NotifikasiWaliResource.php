<?php

namespace App\Filament\Resources\NotifikasiWalis;

use App\Filament\Resources\NotifikasiWalis\Pages\CreateNotifikasiWali;
use App\Filament\Resources\NotifikasiWalis\Pages\EditNotifikasiWali;
use App\Filament\Resources\NotifikasiWalis\Pages\ListNotifikasiWalis;
use App\Filament\Resources\NotifikasiWalis\Pages\ViewNotifikasiWali;
use App\Filament\Resources\NotifikasiWalis\Schemas\NotifikasiWaliForm;
use App\Filament\Resources\NotifikasiWalis\Schemas\NotifikasiWaliInfolist;
use App\Filament\Resources\NotifikasiWalis\Tables\NotifikasiWalisTable;
use App\Models\NotifikasiWali;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class NotifikasiWaliResource extends Resource
{
    protected static ?string $model = NotifikasiWali::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Portal Wali';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBellAlert;

    protected static ?string $navigationLabel = 'NOTIFIKASI WALI';

    protected static ?string $modelLabel = 'NOTIFIKASI WALI';

    protected static ?string $pluralModelLabel = 'NOTIFIKASI WALI';

    protected static ?string $recordTitleAttribute = 'judul';

    public static function form(Schema $schema): Schema
    {
        return NotifikasiWaliForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return NotifikasiWaliInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return NotifikasiWalisTable::configure($table);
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
            'index' => ListNotifikasiWalis::route('/'),
            'create' => CreateNotifikasiWali::route('/create'),
            'view' => ViewNotifikasiWali::route('/{record}'),
            'edit' => EditNotifikasiWali::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return MenuAccess::can(static::class);
    }
}
