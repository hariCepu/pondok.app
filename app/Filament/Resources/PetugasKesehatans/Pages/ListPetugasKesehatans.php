<?php

namespace App\Filament\Resources\PetugasKesehatans\Pages;

use App\Filament\Resources\Gurus\GuruResource;
use App\Filament\Resources\PetugasKesehatans\PetugasKesehatanResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPetugasKesehatans extends ListRecords
{
    protected static string $resource = PetugasKesehatanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Tambah Guru / Petugas')
                ->url(GuruResource::getUrl('create')),
        ];
    }
}