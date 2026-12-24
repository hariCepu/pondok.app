<?php

namespace App\Filament\Resources\BookingKunjungans\Pages;

use App\Filament\Resources\BookingKunjungans\BookingKunjunganResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditBookingKunjungan extends EditRecord
{
    protected static string $resource = BookingKunjunganResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['total_tamu'] = (int) ($data['jumlah_laki_dewasa'] ?? 0)
            + (int) ($data['jumlah_wanita_dewasa'] ?? 0)
            + (int) ($data['jumlah_anak_anak'] ?? 0);

        return $data;
    }
}
