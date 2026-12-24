<?php

namespace App\Filament\Resources\PertamananKegiatans;

use App\Filament\Resources\PertamananKegiatans\Pages\CreatePertamananKegiatan;
use App\Filament\Resources\PertamananKegiatans\Pages\EditPertamananKegiatan;
use App\Filament\Resources\PertamananKegiatans\Pages\ListPertamananKegiatans;
use App\Filament\Resources\PertamananKegiatans\Pages\ViewPertamananKegiatan;
use App\Filament\Resources\PertamananKegiatans\Schemas\PertamananKegiatanForm;
use App\Filament\Resources\PertamananKegiatans\Schemas\PertamananKegiatanInfolist;
use App\Filament\Resources\PertamananKegiatans\Tables\PertamananKegiatansTable;
use App\Models\PertamananKegiatan;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PertamananKegiatanResource extends Resource
{
    protected static ?string $model = PertamananKegiatan::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Bidang Pertamanan & Green House';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquares2x2;

    protected static ?string $navigationLabel = 'Kegiatan Pertamanan';

    protected static ?string $modelLabel = 'Kegiatan Pertamanan';

    protected static ?string $pluralModelLabel = 'KEGIATAN PERTAMANAN';

    protected static ?string $recordTitleAttribute = 'nama_tanaman';

    protected static ?int $navigationSort = 11;

    public static function form(Schema $schema): Schema
    {
        return PertamananKegiatanForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return PertamananKegiatanInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PertamananKegiatansTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPertamananKegiatans::route('/'),
            'create' => CreatePertamananKegiatan::route('/create'),
            'view' => ViewPertamananKegiatan::route('/{record}'),
            'edit' => EditPertamananKegiatan::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return MenuAccess::can(static::class);
    }
}
