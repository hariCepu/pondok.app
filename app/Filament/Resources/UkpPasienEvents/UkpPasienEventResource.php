<?php

namespace App\Filament\Resources\UkpPasienEvents;

use App\Filament\Resources\UkpPasienEvents\Pages\CreateUkpPasienEvent;
use App\Filament\Resources\UkpPasienEvents\Pages\EditUkpPasienEvent;
use App\Filament\Resources\UkpPasienEvents\Pages\ListUkpPasienEvents;
use App\Filament\Resources\UkpPasienEvents\Pages\ViewUkpPasienEvent;
use App\Filament\Resources\UkpPasienEvents\Schemas\UkpPasienEventForm;
use App\Filament\Resources\UkpPasienEvents\Schemas\UkpPasienEventInfolist;
use App\Filament\Resources\UkpPasienEvents\Tables\UkpPasienEventsTable;
use App\Models\UkpPasienEvent;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class UkpPasienEventResource extends Resource
{
    protected static ?string $model = UkpPasienEvent::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Bidang Kesehatan';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static ?string $navigationLabel = 'Pasien Event';

    protected static ?string $modelLabel = 'Pasien Event';

    protected static ?string $pluralModelLabel = 'PASIEN EVENT';

    protected static ?string $recordTitleAttribute = 'id';

    public static function form(Schema $schema): Schema
    {
        return UkpPasienEventForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return UkpPasienEventInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UkpPasienEventsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListUkpPasienEvents::route('/'),
            'create' => CreateUkpPasienEvent::route('/create'),
            'view' => ViewUkpPasienEvent::route('/{record}'),
            'edit' => EditUkpPasienEvent::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return MenuAccess::can(static::class);
    }
}