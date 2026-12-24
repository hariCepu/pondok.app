<?php

namespace App\Filament\Resources\TamuRombongans\Pages;

use App\Filament\Resources\TamuRombongans\TamuRombonganResource;
use App\Filament\Resources\Tamus\TamuResource;
use App\Models\Tamu;
use App\Models\TamuRombongan;
use App\Support\TamuPenerimaan;
use Filament\Actions\Action;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Throwable;

class CreateTamuRombongan extends CreateRecord
{
    protected static string $resource = TamuRombonganResource::class;

    protected static ?string $title = 'PENERIMAAN TAMU';

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Data penerimaan tamu berhasil disimpan.';
    }

    protected function getCreateFormAction(): Action
    {
        return parent::getCreateFormAction()->label('Simpan');
    }

    protected function getCreateAnotherFormAction(): Action
    {
        return parent::getCreateAnotherFormAction()->label('Simpan & Tambah Lagi');
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return $data;
    }

    protected function handleRecordCreation(array $data): Model
    {
        $isPribadi = TamuPenerimaan::jenis($data['jenis_penerimaan'] ?? null) === TamuPenerimaan::JENIS_PRIBADI;
        $inputFoto = $data['foto'] ?? null;
        $fotoBaru = null;

        try {
            if ($isPribadi) {
                $payload = TamuPenerimaan::payloadPribadi($data);
                $fotoBaru = $this->catatFotoBaru($inputFoto, $payload);
                $record = DB::transaction(fn () => Tamu::create($payload));
            } else {
                $payload = TamuPenerimaan::payloadRombongan($data);
                $fotoBaru = $this->catatFotoBaru($inputFoto, $payload);
                $record = DB::transaction(fn () => TamuRombongan::create($payload));
            }

            return $record;
        } catch (Throwable $exception) {
            if ($fotoBaru) {
                TamuPenerimaan::hapusFoto($fotoBaru);
            }

            throw $exception;
        }
    }

    protected function catatFotoBaru(?string $inputFoto, array $payload): ?string
    {
        if (! TamuPenerimaan::isDataUrl($inputFoto) || empty($payload['foto'])) {
            return null;
        }

        $fotoBaru = $payload['foto'];

        DB::afterRollback(fn () => TamuPenerimaan::hapusFoto($fotoBaru));

        return $fotoBaru;
    }

    protected function getRedirectUrl(): string
    {
        if ($this->record instanceof Tamu) {
            return TamuResource::getUrl('view', ['record' => $this->record]);
        }

        return TamuRombonganResource::getUrl('view', ['record' => $this->record]);
    }
}
