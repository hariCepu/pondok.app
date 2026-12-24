<?php

namespace App\Filament\Resources\ProgressPengajians;

use App\Filament\Resources\ProgressPengajians\Pages\CreateProgressPengajian;
use App\Filament\Resources\ProgressPengajians\Pages\EditProgressPengajian;
use App\Filament\Resources\ProgressPengajians\Pages\ListProgressPengajians;
use App\Filament\Resources\ProgressPengajians\Pages\ViewProgressPengajian;
use App\Filament\Resources\ProgressPengajians\Schemas\ProgressPengajianForm;
use App\Filament\Resources\ProgressPengajians\Tables\ProgressPengajiansTable;
use App\Models\ProgressPengajian;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ProgressPengajianResource extends Resource
{
    protected static ?string $model = ProgressPengajian::class;

    protected static string|BackedEnum|null $navigationIcon =
        Heroicon::OutlinedChartBar;

    protected static string|\UnitEnum|null $navigationGroup = 'Pengajian';

    protected static ?string $navigationLabel = 'Progress Pengajian';

    protected static ?string $modelLabel = 'Progress Pengajian';

    protected static ?string $pluralModelLabel = 'PROGRESS PENGAJIAN';

    protected static ?string $recordTitleAttribute = 'id';

    public static function form(Schema $schema): Schema
    {
        return ProgressPengajianForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProgressPengajiansTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProgressPengajians::route('/'),
            'create' => CreateProgressPengajian::route('/create'),
            'view' => ViewProgressPengajian::route('/{record}'),
            'edit' => EditProgressPengajian::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return MenuAccess::can(static::class);
    }
}
