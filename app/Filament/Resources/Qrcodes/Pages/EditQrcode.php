<?php

namespace App\Filament\Resources\Qrcodes\Pages;

use App\Filament\Resources\Qrcodes\QrcodeResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditQrcode extends EditRecord
{
    protected static string $resource = QrcodeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
