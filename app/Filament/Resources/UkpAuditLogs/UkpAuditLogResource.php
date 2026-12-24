<?php

namespace App\Filament\Resources\UkpAuditLogs;

use App\Filament\Resources\UkpAuditLogs\Pages\ListUkpAuditLogs;
use App\Filament\Resources\UkpAuditLogs\Pages\ViewUkpAuditLog;
use App\Filament\Resources\UkpAuditLogs\Schemas\UkpAuditLogForm;
use App\Filament\Resources\UkpAuditLogs\Schemas\UkpAuditLogInfolist;
use App\Filament\Resources\UkpAuditLogs\Tables\UkpAuditLogsTable;
use App\Models\UkpAuditLog;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class UkpAuditLogResource extends Resource
{
    protected static ?string $model = UkpAuditLog::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Bidang Kesehatan';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShieldCheck;

    protected static ?string $navigationLabel = 'Audit Kesehatan';

    protected static ?string $modelLabel = 'Audit';

    protected static ?string $pluralModelLabel = 'AUDIT KESEHATAN';

    protected static ?string $recordTitleAttribute = 'id';

    public static function form(Schema $schema): Schema
    {
        return UkpAuditLogForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return UkpAuditLogInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UkpAuditLogsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListUkpAuditLogs::route('/'),
            'view' => ViewUkpAuditLog::route('/{record}'),
        ];
    }

    public static function canViewAny(): bool
    {
        return MenuAccess::can(static::class);
    }
}