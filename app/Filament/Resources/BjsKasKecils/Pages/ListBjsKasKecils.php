<?php

namespace App\Filament\Resources\BjsKasKecils\Pages;

use App\Filament\Resources\BjsKasKecils\BjsKasKecilResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBjsKasKecils extends ListRecords
{
    protected static string $resource = BjsKasKecilResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('lpj')
                ->label('Laporan LPJ Kas Kecil Bengkel')
                ->icon('heroicon-o-document-chart-bar')
                ->color('gray')
                ->url(route('bengkel-kas-kecil-lpj'))
                ->openUrlInNewTab(),
            CreateAction::make(),
        ];
    }
}