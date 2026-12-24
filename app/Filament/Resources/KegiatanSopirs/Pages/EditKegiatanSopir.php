<?php

namespace App\Filament\Resources\KegiatanSopirs\Pages;

use App\Filament\Resources\KegiatanSopirs\KegiatanSopirResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditKegiatanSopir extends EditRecord
{
    protected static string $resource = KegiatanSopirResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}