<?php

namespace App\Filament\Resources\UkpEventKesehatans;

use App\Filament\Resources\UkpEventKesehatans\Pages\CreateUkpEventKesehatan;
use App\Filament\Resources\UkpEventKesehatans\Pages\EditUkpEventKesehatan;
use App\Filament\Resources\UkpEventKesehatans\Pages\ListUkpEventKesehatans;
use App\Filament\Resources\UkpEventKesehatans\Pages\ViewUkpEventKesehatan;
use App\Filament\Resources\UkpEventKesehatans\Relations\PasienEventsRelationManager;
use App\Filament\Resources\UkpEventKesehatans\Schemas\UkpEventKesehatanForm;
use App\Filament\Resources\UkpEventKesehatans\Schemas\UkpEventKesehatanInfolist;
use App\Filament\Resources\UkpEventKesehatans\Tables\UkpEventKesehatansTable;
use App\Models\UkpEventKesehatan;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class UkpEventKesehatanResource extends Resource
{
    protected static ?string $model = UkpEventKesehatan::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Bidang Kesehatan';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static ?string $navigationLabel = 'Kesehatan Event';

    protected static ?string $modelLabel = 'Event Kesehatan';

    protected static ?string $pluralModelLabel = 'KESEHATAN EVENT';

    protected static ?string $recordTitleAttribute = 'nama_event';

    public static function form(Schema $schema): Schema
    {
        return UkpEventKesehatanForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return UkpEventKesehatanInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UkpEventKesehatansTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            PasienEventsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListUkpEventKesehatans::route('/'),
            'create' => CreateUkpEventKesehatan::route('/create'),
            'view' => ViewUkpEventKesehatan::route('/{record}'),
            'edit' => EditUkpEventKesehatan::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return MenuAccess::can(static::class);
    }
}
