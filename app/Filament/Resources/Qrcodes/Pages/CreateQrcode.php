<?php

namespace App\Filament\Resources\Qrcodes\Pages;

use App\Filament\Resources\Qrcodes\QrcodeResource;
use Filament\Resources\Pages\CreateRecord;

class CreateQrcode extends CreateRecord
{
    protected static string $resource = QrcodeResource::class;
}
