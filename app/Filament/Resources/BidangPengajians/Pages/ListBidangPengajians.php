<?php

namespace App\Filament\Resources\BidangPengajians\Pages;

use App\Filament\Resources\BidangPengajians\BidangPengajianResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBidangPengajians extends ListRecords
{
    protected static string $resource = BidangPengajianResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
