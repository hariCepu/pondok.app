<?php

namespace App\Filament\Resources\BookingKunjungans\Pages;

use App\Filament\Resources\BookingKunjungans\BookingKunjunganResource;
use Filament\Resources\Pages\CreateRecord;

class CreateBookingKunjungan extends CreateRecord
{
    protected static string $resource = BookingKunjunganResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['total_tamu'] = (int) ($data['jumlah_laki_dewasa'] ?? 0)
            + (int) ($data['jumlah_wanita_dewasa'] ?? 0)
            + (int) ($data['jumlah_anak_anak'] ?? 0);

        return $data;
    }
}
