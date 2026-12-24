<?php

namespace App\Filament\Resources\Qrcodes;

use App\Filament\Resources\Qrcodes\Pages\CreateQrcode;
use App\Filament\Resources\Qrcodes\Pages\EditQrcode;
use App\Filament\Resources\Qrcodes\Pages\ListQrcodes;
use App\Filament\Resources\Qrcodes\Pages\ViewQrcode;
use App\Filament\Resources\Qrcodes\Schemas\QrcodeForm;
use App\Filament\Resources\Qrcodes\Schemas\QrcodeInfolist;
use App\Filament\Resources\Qrcodes\Tables\QrcodesTable;
use App\Models\Qrcode;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class QrcodeResource extends Resource
{
    protected static ?string $model = Qrcode::class;

    protected static string|BackedEnum|null $navigationIcon =
        Heroicon::OutlinedQrCode;

    protected static string|\UnitEnum|null $navigationGroup =
        'PENGUNJUNG';

    protected static ?string $navigationLabel = 'BIKIN QRCODE';

    protected static ?string $modelLabel = 'QR Code';

    protected static ?string $pluralModelLabel = 'BIKIN QRCODE';

    protected static ?string $recordTitleAttribute = 'code';

    public static function form(Schema $schema): Schema
    {
        return QrcodeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return QrcodesTable::configure($table);
    }

    public static function infolist(Schema $schema): Schema
    {
        return QrcodeInfolist::configure($schema);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListQrcodes::route('/'),
            'create' => CreateQrcode::route('/create'),
            'view' => ViewQrcode::route('/{record}'),
            'edit' => EditQrcode::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return MenuAccess::can(static::class);
    }
}
