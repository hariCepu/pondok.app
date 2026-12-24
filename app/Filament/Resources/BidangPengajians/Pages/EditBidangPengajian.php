<?php

namespace App\Filament\Resources\BidangPengajians\Pages;

use App\Filament\Resources\BidangPengajians\BidangPengajianResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditBidangPengajian extends EditRecord
{
    protected static string $resource = BidangPengajianResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
