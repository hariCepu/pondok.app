<?php

namespace App\Filament\Resources\PertamananKegiatans\Pages;

use App\Filament\Resources\PertamananKegiatans\PertamananKegiatanResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditPertamananKegiatan extends EditRecord
{
    protected static string $resource = PertamananKegiatanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
