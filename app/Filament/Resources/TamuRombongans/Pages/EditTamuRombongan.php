<?php

namespace App\Filament\Resources\TamuRombongans\Pages;

use App\Filament\Resources\TamuRombongans\TamuRombonganResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditTamuRombongan extends EditRecord
{
    protected static string $resource = TamuRombonganResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['jumlah_tamu'] = count($data['kode_qrcodes'] ?? []);

        return $data;
    }
}
