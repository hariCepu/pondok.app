<?php

namespace App\Filament\Resources\UkpRawatInaps\Pages;

use App\Filament\Resources\UkpRawatInaps\UkpRawatInapResource;
use App\Models\UkpBed;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditUkpRawatInap extends EditRecord
{
    protected static string $resource = UkpRawatInapResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = auth()->id();

        return $data;
    }

    protected function afterSave(): void
    {
        $this->syncBed();
    }

    /**
     * Sinkron status bed sesuai status rawat inap.
     */
    protected function syncBed(): void
    {
        if ($this->record->bed_id) {
            $status = in_array($this->record->status, ['dirawat', 'observasi'])
                ? 'terisi'
                : 'kosong';

            UkpBed::where('id', $this->record->bed_id)->update(['status' => $status]);
        }
    }
}
