<?php

namespace App\Filament\Resources\Izins\Pages;

use App\Filament\Resources\Izins\IzinResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditIzin extends EditRecord
{
    protected static string $resource = IzinResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    /**
     * Saat admin mengubah status (bukan menunggu lagi),
     * catat siapa yang menyetujui/menolak dan kapan.
     */
    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (($data['status'] ?? null) !== 'menunggu') {
            $data['disetujui_oleh'] = auth()->id();
            $data['disetujui_at'] = now();
        } else {
            $data['disetujui_oleh'] = null;
            $data['disetujui_at'] = null;
        }

        return $data;
    }
}
