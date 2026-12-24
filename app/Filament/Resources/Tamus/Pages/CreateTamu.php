<?php

namespace App\Filament\Resources\Tamus\Pages;

use App\Filament\Resources\TamuRombongans\TamuRombonganResource;
use App\Filament\Resources\Tamus\TamuResource;
use Filament\Resources\Pages\CreateRecord;

class CreateTamu extends CreateRecord
{
    protected static string $resource = TamuResource::class;

    public function mount(): void
    {
        $this->redirect(TamuRombonganResource::getUrl('create'));
    }
}
