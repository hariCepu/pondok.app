<?php

namespace App\Filament\Resources\UkpRawatInaps\Pages;

use App\Filament\Resources\UkpRawatInaps\UkpRawatInapResource;
use App\Models\UkpBed;
use Filament\Resources\Pages\CreateRecord;

class CreateUkpRawatInap extends CreateRecord
{
    protected static string $resource = UkpRawatInapResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = auth()->id();
        $data['updated_by'] = auth()->id();

        // Validasi bed terisi bila status aktif rawat.
        if (! empty($data['bed_id']) && in_array($data['status'], ['dirawat', 'observasi'])) {
            $bed = UkpBed::find($data['bed_id']);
            if ($bed && $bed->status === 'terisi') {
                throw new \RuntimeException("Bed '{$bed->nama_bed}' sedang terisi.");
            }
        }

        return $data;
    }

    protected function afterCreate(): void
    {
        $this->syncBed();
    }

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
