<?php

namespace App\Filament\Resources\TamuRombongans\Pages;

use App\Filament\Resources\TamuRombongans\TamuRombonganResource;
use Filament\Resources\Pages\CreateRecord;

class CreateTamuRombongan extends CreateRecord
{
    protected static string $resource = TamuRombonganResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (! isset($data['kode_qrcodes']) || empty($data['kode_qrcodes'])) {
            $data['kode_qrcodes'] = [];
        }

        $data['jumlah_tamu'] = count($data['kode_qrcodes']);

        return $data;
    }
}
