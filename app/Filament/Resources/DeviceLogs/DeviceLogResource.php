<?php

namespace App\Filament\Resources\DeviceLogs;

use App\Filament\Resources\DeviceLogs\Pages\CreateDeviceLog;
use App\Filament\Resources\DeviceLogs\Pages\EditDeviceLog;
use App\Filament\Resources\DeviceLogs\Pages\ListDeviceLogs;
use App\Filament\Resources\DeviceLogs\Pages\ViewDeviceLog;
use App\Filament\Resources\DeviceLogs\Schemas\DeviceLogForm;
use App\Filament\Resources\DeviceLogs\Schemas\DeviceLogInfolist;
use App\Filament\Resources\DeviceLogs\Tables\DeviceLogsTable;
use App\Models\DeviceLog;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class DeviceLogResource extends Resource
{
    protected static ?string $model = DeviceLog::class;

    /*
    |--------------------------------------------------------------------------
    | NAVIGATION
    |--------------------------------------------------------------------------
    */

    protected static string|BackedEnum|null $navigationIcon =
        Heroicon::OutlinedClipboardDocumentList;

    protected static string|\UnitEnum|null $navigationGroup =
        'DEVICE MANAGEMENT';

    protected static ?string $navigationLabel =
        'RFID Logs';

    protected static ?string $modelLabel =
        'RFID Log';

    protected static ?string $pluralModelLabel =
        'RFID LOGS';

    /*
    |--------------------------------------------------------------------------
    | TITLE ATTRIBUTE
    |--------------------------------------------------------------------------
    */

    protected static ?string $recordTitleAttribute =
        'rfid';

    /*
    |--------------------------------------------------------------------------
    | FORM
    |--------------------------------------------------------------------------
    */

    public static function form(Schema $schema): Schema
    {
        return DeviceLogForm::configure($schema);
    }

    /*
    |--------------------------------------------------------------------------
    | INFOLIST
    |--------------------------------------------------------------------------
    */

    public static function infolist(Schema $schema): Schema
    {
        return DeviceLogInfolist::configure($schema);
    }

    /*
    |--------------------------------------------------------------------------
    | TABLE
    |--------------------------------------------------------------------------
    */

    public static function table(Table $table): Table
    {
        return DeviceLogsTable::configure($table);
    }

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public static function getRelations(): array
    {
        return [];
    }

    /*
    |--------------------------------------------------------------------------
    | PAGES
    |--------------------------------------------------------------------------
    */

    public static function getPages(): array
    {
        return [

            'index' => ListDeviceLogs::route('/'),

            /*
            |--------------------------------------------------------------------------
            | OPTIONAL
            |--------------------------------------------------------------------------
            | Biasanya RFID log tidak dibuat manual
            */

            'create' => CreateDeviceLog::route('/create'),

            'view' => ViewDeviceLog::route('/{record}'),

            'edit' => EditDeviceLog::route('/{record}/edit'),

        ];
    }

    public static function canViewAny(): bool
    {
        return MenuAccess::can(static::class);
    }
}
