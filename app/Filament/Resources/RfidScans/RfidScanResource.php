<?php

namespace App\Filament\Resources\RfidScans;

use App\Filament\Resources\RfidScans\Pages\CreateRfidScan;
use App\Filament\Resources\RfidScans\Pages\EditRfidScan;
use App\Filament\Resources\RfidScans\Pages\ListRfidScans;
use App\Filament\Resources\RfidScans\Pages\ViewRfidScan;
use App\Filament\Resources\RfidScans\Schemas\RfidScanForm;
use App\Filament\Resources\RfidScans\Schemas\RfidScanInfolist;
use App\Filament\Resources\RfidScans\Tables\RfidScansTable;
use App\Models\RfidScan;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class RfidScanResource extends Resource
{
    protected static ?string $model = RfidScan::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'rfidscan';

    public static function form(Schema $schema): Schema
    {
        return RfidScanForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return RfidScanInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RfidScansTable::configure($table);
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
            'index' => ListRfidScans::route('/'),
            'create' => CreateRfidScan::route('/create'),
            'view' => ViewRfidScan::route('/{record}'),
            'edit' => EditRfidScan::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return MenuAccess::can(static::class);
    }
}
