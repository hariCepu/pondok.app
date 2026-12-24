<?php

namespace App\Filament\Resources\PertamananLokasis\Pages;

use App\Filament\Resources\PertamananLokasis\PertamananLokasiResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditPertamananLokasi extends EditRecord
{
    protected static string $resource = PertamananLokasiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
