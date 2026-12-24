<?php

namespace App\Filament\Resources\Statuses;

use App\Filament\Resources\Statuses\Pages\CreateStatus;
use App\Filament\Resources\Statuses\Pages\EditStatus;
use App\Filament\Resources\Statuses\Pages\ListStatuses;
use App\Filament\Resources\Statuses\Pages\ViewStatus;
use App\Filament\Resources\Statuses\Schemas\StatusForm;
use App\Filament\Resources\Statuses\Schemas\StatusInfolist;
use App\Filament\Resources\Statuses\Tables\StatusesTable;
use App\Models\Status;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class StatusResource extends Resource
{
    /**
     * MODEL
     */
    protected static ?string $model = Status::class;

    /**
     * NAVIGATION
     */
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|\UnitEnum|null $navigationGroup = 'Data Santri';

    protected static ?string $navigationLabel = 'STATUS';

    /**
     * LABEL
     */
    protected static ?string $modelLabel = 'STATUS';

    protected static ?string $pluralModelLabel = 'DATA STATUS';

    /**
     * TITLE RECORD
     */
    protected static ?string $recordTitleAttribute = 'nama';

    /**
     * FORM
     */
    public static function form(Schema $schema): Schema
    {
        return StatusForm::configure($schema);
    }

    /**
     * INFOLIST
     */
    public static function infolist(Schema $schema): Schema
    {
        return StatusInfolist::configure($schema);
    }

    /**
     * TABLE
     */
    public static function table(Table $table): Table
    {
        return StatusesTable::configure($table);
    }

    /**
     * RELATIONS
     */
    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    /**
     * PAGES
     */
    public static function getPages(): array
    {
        return [
            'index' => ListStatuses::route('/'),
            'create' => CreateStatus::route('/create'),
            'view' => ViewStatus::route('/{record}'),
            'edit' => EditStatus::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return MenuAccess::can(static::class);
    }
}
