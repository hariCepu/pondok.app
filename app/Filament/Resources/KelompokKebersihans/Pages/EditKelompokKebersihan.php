<?php

namespace App\Filament\Resources\KelompokKebersihans\Pages;

use App\Filament\Resources\KelompokKebersihans\KelompokKebersihanResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditKelompokKebersihan extends EditRecord
{
    protected static string $resource = KelompokKebersihanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
