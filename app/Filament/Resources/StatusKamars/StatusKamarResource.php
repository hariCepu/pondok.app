<?php

namespace App\Filament\Resources\StatusKamars;

use App\Filament\Resources\StatusKamars\Pages\CreateStatusKamar;
use App\Filament\Resources\StatusKamars\Pages\EditStatusKamar;
use App\Filament\Resources\StatusKamars\Pages\ListStatusKamars;
use App\Filament\Resources\StatusKamars\Pages\ViewStatusKamar;
use App\Filament\Resources\StatusKamars\Schemas\StatusKamarForm;
use App\Filament\Resources\StatusKamars\Schemas\StatusKamarInfolist;
use App\Filament\Resources\StatusKamars\Tables\StatusKamarsTable;
use App\Models\StatusKamar;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class StatusKamarResource extends Resource
{
    protected static ?string $model = StatusKamar::class;

    protected static ?string $navigationLabel = 'STATUS KAMAR';

    protected static ?string $modelLabel = 'STATUS KAMAR';

    protected static ?string $pluralModelLabel = 'STATUS KAMAR';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquares2x2;

    protected static string|\UnitEnum|null $navigationGroup = 'MASTER DATA';

    protected static ?string $recordTitleAttribute = 'nama';

    public static function form(Schema $schema): Schema
    {
        return StatusKamarForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return StatusKamarInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return StatusKamarsTable::configure($table);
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
            'index' => ListStatusKamars::route('/'),
            'create' => CreateStatusKamar::route('/create'),
            'view' => ViewStatusKamar::route('/{record}'),
            'edit' => EditStatusKamar::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return MenuAccess::can(static::class);
    }
}
