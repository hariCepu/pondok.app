<?php

namespace App\Filament\Resources\UkpStockMovements;

use App\Filament\Resources\UkpStockMovements\Pages\ListUkpStockMovements;
use App\Filament\Resources\UkpStockMovements\Pages\ViewUkpStockMovement;
use App\Filament\Resources\UkpStockMovements\Schemas\UkpStockMovementForm;
use App\Filament\Resources\UkpStockMovements\Schemas\UkpStockMovementInfolist;
use App\Filament\Resources\UkpStockMovements\Tables\UkpStockMovementsTable;
use App\Models\UkpStockMovement;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class UkpStockMovementResource extends Resource
{
    protected static ?string $model = UkpStockMovement::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Bidang Kesehatan';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowPathRoundedSquare;

    protected static ?string $navigationLabel = 'Histori Stok';

    protected static ?string $modelLabel = 'Histori Stok';

    protected static ?string $pluralModelLabel = 'HISTORI STOK';

    protected static ?string $recordTitleAttribute = 'id';

    public static function form(Schema $schema): Schema
    {
        return UkpStockMovementForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return UkpStockMovementInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UkpStockMovementsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListUkpStockMovements::route('/'),
            'view' => ViewUkpStockMovement::route('/{record}'),
        ];
    }

    public static function canViewAny(): bool
    {
        return MenuAccess::can(static::class);
    }

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::getEloquentQuery()
            ->when(
                \Filament\Facades\Filament::auth()->user()?->unit_ukp_id,
                fn ($q) => $q->where('unit_ukp_id', \Filament\Facades\Filament::auth()->user()->unit_ukp_id),
            );
    }
}