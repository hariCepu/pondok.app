<?php

namespace App\Filament\Resources\ProgressPengajians\Pages;

use App\Filament\Resources\ProgressPengajians\ProgressPengajianResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditProgressPengajian extends EditRecord
{
    protected static string $resource = ProgressPengajianResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
