<?php

namespace App\Filament\Resources\BookingKunjungans;

use App\Filament\Resources\BookingKunjungans\Pages\CreateBookingKunjungan;
use App\Filament\Resources\BookingKunjungans\Pages\EditBookingKunjungan;
use App\Filament\Resources\BookingKunjungans\Pages\ListBookingKunjungans;
use App\Filament\Resources\BookingKunjungans\Pages\ViewBookingKunjungan;
use App\Filament\Resources\BookingKunjungans\Schemas\BookingKunjunganForm;
use App\Filament\Resources\BookingKunjungans\Schemas\BookingKunjunganInfolist;
use App\Filament\Resources\BookingKunjungans\Tables\BookingKunjungansTable;
use App\Models\BookingKunjungan;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class BookingKunjunganResource extends Resource
{
    protected static ?string $model = BookingKunjungan::class;

    protected static ?string $navigationLabel = 'BOOKING KUNJUNGAN';

    protected static ?string $modelLabel = 'BOOKING KUNJUNGAN';

    protected static ?string $pluralModelLabel = 'BOOKING KUNJUNGAN';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static string|\UnitEnum|null $navigationGroup = 'PENGUNJUNG';

    protected static ?string $recordTitleAttribute = 'nama_rombongan';

    public static function form(Schema $schema): Schema
    {
        return BookingKunjunganForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return BookingKunjunganInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BookingKunjungansTable::configure($table);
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
            'index' => ListBookingKunjungans::route('/'),
            'create' => CreateBookingKunjungan::route('/create'),
            'view' => ViewBookingKunjungan::route('/{record}'),
            'edit' => EditBookingKunjungan::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return MenuAccess::can(static::class);
    }
}
