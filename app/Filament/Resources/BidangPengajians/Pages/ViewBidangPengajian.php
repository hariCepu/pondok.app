<?php

namespace App\Filament\Resources\BidangPengajians\Pages;

use App\Filament\Resources\BidangPengajians\BidangPengajianResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewBidangPengajian extends ViewRecord
{
    protected static string $resource = BidangPengajianResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
