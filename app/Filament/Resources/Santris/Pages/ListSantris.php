<?php

namespace App\Filament\Resources\Santris\Pages;

use App\Filament\Resources\Santris\SantriResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSantris extends ListRecords
{
    protected static string $resource = SantriResource::class;

    protected array $extraBodyAttributes = [
        'class' => 'santri-excel-page',
    ];

    protected function getHeaderActions(): array
    {
        return [
            Action::make('cetakLaporan')
                ->label('Cetak Laporan')
                ->icon('heroicon-o-printer')
                ->color('gray')
                ->url(route('laporan-santri'))
                ->openUrlInNewTab(),
            CreateAction::make(),
        ];
    }
}
