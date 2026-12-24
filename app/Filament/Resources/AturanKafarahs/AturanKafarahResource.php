<?php

namespace App\Filament\Resources\AturanKafarahs;

use App\Filament\Resources\AturanKafarahs\Pages\CreateAturanKafarah;
use App\Filament\Resources\AturanKafarahs\Pages\EditAturanKafarah;
use App\Filament\Resources\AturanKafarahs\Pages\ListAturanKafarahs;
use App\Filament\Resources\AturanKafarahs\Pages\ViewAturanKafarah;
use App\Filament\Resources\AturanKafarahs\Schemas\AturanKafarahForm;
use App\Filament\Resources\AturanKafarahs\Tables\AturanKafarahsTable;
use App\Models\AturanKafarah;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class AturanKafarahResource extends Resource
{
    protected static ?string $model = AturanKafarah::class;

    protected static string|BackedEnum|null $navigationIcon =
        Heroicon::OutlinedScale;

    protected static string|\UnitEnum|null $navigationGroup =
        'Monitoring Kegiatan';

    protected static ?string $navigationLabel = 'Aturan Kafarah / Pembinaan';

    protected static ?string $modelLabel = 'Aturan Kafarah / Pembinaan';

    protected static ?string $pluralModelLabel = 'ATURAN KAFARAH / PEMBINAAN';

    protected static ?string $recordTitleAttribute = 'id';

    public static function form(Schema $schema): Schema
    {
        return AturanKafarahForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AturanKafarahsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAturanKafarahs::route('/'),
            'create' => CreateAturanKafarah::route('/create'),
            'view' => ViewAturanKafarah::route('/{record}'),
            'edit' => EditAturanKafarah::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return MenuAccess::can(static::class);
    }
}
