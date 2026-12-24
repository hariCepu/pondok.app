<?php

namespace App\Filament\Resources\TamuRombongans\Pages;

use App\Filament\Resources\TamuRombongans\TamuRombonganResource;
use App\Support\TamuPenerimaan;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Throwable;

class EditTamuRombongan extends EditRecord
{
    protected static string $resource = TamuRombonganResource::class;

    protected static ?string $title = 'PENERIMAAN TAMU';

    protected ?string $fotoBaru = null;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['jenis_penerimaan'] = TamuPenerimaan::JENIS_ROMBONGAN;

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $oldFoto = $this->record?->foto;
        $inputFoto = $data['foto'] ?? null;

        $payload = TamuPenerimaan::payloadRombongan($data, $oldFoto, $this->record?->jumlah_tamu);

        if (TamuPenerimaan::isDataUrl($inputFoto) && ! empty($payload['foto'])) {
            $this->fotoBaru = $payload['foto'];

            DB::afterRollback(fn () => TamuPenerimaan::hapusFoto($this->fotoBaru));
        }

        return $payload;
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        try {
            return DB::transaction(fn () => parent::handleRecordUpdate($record, $data));
        } catch (Throwable $exception) {
            if ($this->fotoBaru) {
                TamuPenerimaan::hapusFoto($this->fotoBaru);
                $this->fotoBaru = null;
            }

            throw $exception;
        }
    }
}
