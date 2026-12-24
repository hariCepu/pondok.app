<?php

namespace App\Filament\Resources\PertamananKasKecils\Pages;

use App\Filament\Resources\PertamananKasKecils\PertamananKasKecilResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPertamananKasKecils extends ListRecords
{
    protected static string $resource = PertamananKasKecilResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('lpj')
                ->label('Laporan LPJ Kas Kecil Pertamanan')
                ->icon('heroicon-o-document-chart-bar')
                ->color('gray')
                ->url(route('pertamanan-kas-kecil-lpj'))
                ->openUrlInNewTab(),
            CreateAction::make(),
        ];
    }
}
