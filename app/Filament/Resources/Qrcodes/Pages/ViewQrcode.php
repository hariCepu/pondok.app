<?php

namespace App\Filament\Resources\Qrcodes\Pages;

use App\Filament\Resources\Qrcodes\QrcodeResource;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewQrcode extends ViewRecord
{
    protected static string $resource = QrcodeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('printCard')
                ->label('Cetak Kartu')
                ->icon('heroicon-o-printer')
                ->color('gray')
                ->url(fn () => route('qrcode-card', $this->record))
                ->openUrlInNewTab(),
            EditAction::make(),
        ];
    }
}
