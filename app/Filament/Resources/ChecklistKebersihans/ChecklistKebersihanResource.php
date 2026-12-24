<?php

namespace App\Filament\Resources\ChecklistKebersihans;

use App\Filament\Resources\ChecklistKebersihans\Pages\CreateChecklistKebersihan;
use App\Filament\Resources\ChecklistKebersihans\Pages\EditChecklistKebersihan;
use App\Filament\Resources\ChecklistKebersihans\Pages\ListChecklistKebersihans;
use App\Filament\Resources\ChecklistKebersihans\Pages\ViewChecklistKebersihan;
use App\Filament\Resources\ChecklistKebersihans\Schemas\ChecklistKebersihanForm;
use App\Filament\Resources\ChecklistKebersihans\Schemas\ChecklistKebersihanInfolist;
use App\Filament\Resources\ChecklistKebersihans\Tables\ChecklistKebersihansTable;
use App\Models\ChecklistKebersihan;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ChecklistKebersihanResource extends Resource
{
    protected static ?string $model = ChecklistKebersihan::class;

    protected static ?string $navigationLabel = 'CHECKLIST KEBERSIHAN';

    protected static ?string $modelLabel = 'CHECKLIST KEBERSIHAN';

    protected static ?string $pluralModelLabel = 'CHECKLIST KEBERSIHAN';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static string|\UnitEnum|null $navigationGroup = 'KEBERSIHAN';

    protected static ?string $recordTitleAttribute = 'id';

    public static function form(Schema $schema): Schema
    {
        return ChecklistKebersihanForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ChecklistKebersihanInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ChecklistKebersihansTable::configure($table);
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
            'index' => ListChecklistKebersihans::route('/'),
            'create' => CreateChecklistKebersihan::route('/create'),
            'view' => ViewChecklistKebersihan::route('/{record}'),
            'edit' => EditChecklistKebersihan::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return MenuAccess::can(static::class);
    }
}
