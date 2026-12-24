<?php

namespace App\Filament\Resources\PertamananKegiatans\Pages;

use App\Filament\Resources\PertamananKegiatans\PertamananKegiatanResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPertamananKegiatans extends ListRecords
{
    protected static string $resource = PertamananKegiatanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('laporan')
                ->label('Laporan Pertamanan & Green House')
                ->icon('heroicon-o-document-chart-bar')
                ->color('gray')
                ->url(route('pertamanan-laporan'))
                ->openUrlInNewTab(),
            CreateAction::make(),
        ];
    }
}
