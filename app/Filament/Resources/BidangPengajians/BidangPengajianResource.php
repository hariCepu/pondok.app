<?php

namespace App\Filament\Resources\BidangPengajians;

use App\Filament\Resources\BidangPengajians\Pages\CreateBidangPengajian;
use App\Filament\Resources\BidangPengajians\Pages\EditBidangPengajian;
use App\Filament\Resources\BidangPengajians\Pages\ListBidangPengajians;
use App\Filament\Resources\BidangPengajians\Pages\ViewBidangPengajian;
use App\Filament\Resources\BidangPengajians\Schemas\BidangPengajianForm;
use App\Filament\Resources\BidangPengajians\Tables\BidangPengajiansTable;
use App\Models\BidangPengajian;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class BidangPengajianResource extends Resource
{
    protected static ?string $model = BidangPengajian::class;

    protected static string|BackedEnum|null $navigationIcon =
        Heroicon::OutlinedAcademicCap;

    protected static string|\UnitEnum|null $navigationGroup = 'Pengajian';

    protected static ?string $navigationLabel = 'Bidang Pengajian';

    protected static ?string $modelLabel = 'Bidang Pengajian';

    protected static ?string $pluralModelLabel = 'BIDANG PENGAJIAN';

    protected static ?string $recordTitleAttribute = 'nama';

    public static function form(Schema $schema): Schema
    {
        return BidangPengajianForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BidangPengajiansTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBidangPengajians::route('/'),
            'create' => CreateBidangPengajian::route('/create'),
            'view' => ViewBidangPengajian::route('/{record}'),
            'edit' => EditBidangPengajian::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return MenuAccess::can(static::class);
    }
}
