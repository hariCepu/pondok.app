<?php

namespace App\Filament\Resources\Pelajars;

use App\Filament\Resources\Pelajars\Pages\CreatePelajar;
use App\Filament\Resources\Pelajars\Pages\EditPelajar;
use App\Filament\Resources\Pelajars\Pages\ListPelajars;
use App\Filament\Resources\Pelajars\Pages\ViewPelajar;
use App\Filament\Resources\Pelajars\Schemas\PelajarForm;
use App\Filament\Resources\Pelajars\Schemas\PelajarInfolist;
use App\Filament\Resources\Pelajars\Tables\PelajarsTable;
use App\Models\Pelajar;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PelajarResource extends Resource
{
    protected static ?string $model = Pelajar::class;

    protected static ?string $navigationLabel = 'PELAJAR';

    protected static ?string $modelLabel = 'PELAJAR';

    protected static ?string $pluralModelLabel = 'PELAJAR';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|\UnitEnum|null $navigationGroup = 'Data Santri';

    protected static ?string $recordTitleAttribute = 'nama';

    public static function form(Schema $schema): Schema
    {
        return PelajarForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return PelajarInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PelajarsTable::configure($table);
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
            'index' => ListPelajars::route('/'),
            'create' => CreatePelajar::route('/create'),
            'view' => ViewPelajar::route('/{record}'),
            'edit' => EditPelajar::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return MenuAccess::can(static::class);
    }
}
