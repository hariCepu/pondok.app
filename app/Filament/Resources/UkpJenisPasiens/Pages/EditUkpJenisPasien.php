<?php

namespace App\Filament\Resources\UkpJenisPasiens\Pages;

use App\Filament\Resources\UkpJenisPasiens\UkpJenisPasienResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditUkpJenisPasien extends EditRecord
{
    protected static string $resource = UkpJenisPasienResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}