<?php

namespace App\Filament\Resources\UkpKasKecils\Pages;

use App\Filament\Resources\UkpKasKecils\UkpKasKecilResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListUkpKasKecils extends ListRecords
{
    protected static string $resource = UkpKasKecilResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('lpj')
                ->label('Laporan LPJ Kas Kecil')
                ->icon('heroicon-o-document-chart-bar')
                ->color('gray')
                ->url(route('kas-kecil-lpj'))
                ->openUrlInNewTab(),
            CreateAction::make(),
        ];
    }
}