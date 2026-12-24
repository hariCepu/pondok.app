<?php

namespace App\Filament\Resources\PertamananLokasis;

use App\Filament\Resources\PertamananLokasis\Pages\CreatePertamananLokasi;
use App\Filament\Resources\PertamananLokasis\Pages\EditPertamananLokasi;
use App\Filament\Resources\PertamananLokasis\Pages\ListPertamananLokasis;
use App\Filament\Resources\PertamananLokasis\Pages\ViewPertamananLokasi;
use App\Filament\Resources\PertamananLokasis\Schemas\PertamananLokasiForm;
use App\Filament\Resources\PertamananLokasis\Schemas\PertamananLokasiInfolist;
use App\Filament\Resources\PertamananLokasis\Tables\PertamananLokasisTable;
use App\Models\PertamananLokasi;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PertamananLokasiResource extends Resource
{
    protected static ?string $model = PertamananLokasi::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Bidang Pertamanan & Green House';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHomeModern;

    protected static ?string $navigationLabel = 'Lokasi Pertamanan';

    protected static ?string $modelLabel = 'Lokasi Pertamanan';

    protected static ?string $pluralModelLabel = 'LOKASI PERTAMANAN';

    protected static ?string $recordTitleAttribute = 'nama';

    protected static ?int $navigationSort = 5;

    public static function form(Schema $schema): Schema
    {
        return PertamananLokasiForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return PertamananLokasiInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PertamananLokasisTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPertamananLokasis::route('/'),
            'create' => CreatePertamananLokasi::route('/create'),
            'view' => ViewPertamananLokasi::route('/{record}'),
            'edit' => EditPertamananLokasi::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return MenuAccess::can(static::class);
    }
}
