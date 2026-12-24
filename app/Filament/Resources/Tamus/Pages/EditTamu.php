<?php

namespace App\Filament\Resources\Tamus\Pages;

use App\Filament\Resources\Tamus\TamuResource;
use App\Support\TamuPenerimaan;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Throwable;

class EditTamu extends EditRecord
{
    protected static string $resource = TamuResource::class;

    protected ?string $fotoBaru = null;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $oldFoto = $this->record?->foto;
        $inputFoto = $data['foto'] ?? null;

        $payload = TamuPenerimaan::payloadPribadi($data, $oldFoto);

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
