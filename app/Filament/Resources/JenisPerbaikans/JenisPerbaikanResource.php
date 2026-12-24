<?php

namespace App\Filament\Resources\JenisPerbaikans;

use App\Filament\Resources\JenisPerbaikans\Pages\CreateJenisPerbaikan;
use App\Filament\Resources\JenisPerbaikans\Pages\EditJenisPerbaikan;
use App\Filament\Resources\JenisPerbaikans\Pages\ListJenisPerbaikans;
use App\Filament\Resources\JenisPerbaikans\Pages\ViewJenisPerbaikan;
use App\Filament\Resources\JenisPerbaikans\Schemas\JenisPerbaikanForm;
use App\Filament\Resources\JenisPerbaikans\Schemas\JenisPerbaikanInfolist;
use App\Filament\Resources\JenisPerbaikans\Tables\JenisPerbaikansTable;
use App\Models\JenisPerbaikan;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class JenisPerbaikanResource extends Resource
{
    protected static ?string $model = JenisPerbaikan::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Bidang Bengkel & Sopir';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedWrenchScrewdriver;

    protected static ?string $navigationLabel = 'Jenis Perbaikan';

    protected static ?string $modelLabel = 'Jenis Perbaikan';

    protected static ?string $pluralModelLabel = 'JENIS PERBAIKAN';

    protected static ?string $recordTitleAttribute = 'nama';

    protected static ?int $navigationSort = 6;

    public static function form(Schema $schema): Schema
    {
        return JenisPerbaikanForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return JenisPerbaikanInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return JenisPerbaikansTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListJenisPerbaikans::route('/'),
            'create' => CreateJenisPerbaikan::route('/create'),
            'view' => ViewJenisPerbaikan::route('/{record}'),
            'edit' => EditJenisPerbaikan::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return MenuAccess::can(static::class);
    }
}