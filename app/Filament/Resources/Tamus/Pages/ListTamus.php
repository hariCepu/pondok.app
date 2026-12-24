<?php

namespace App\Filament\Resources\Tamus\Pages;

use App\Filament\Resources\Tamus\TamuResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTamus extends ListRecords
{
    protected static string $resource = TamuResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('laporanMasukKeluar')
                ->label('Laporan Masuk Keluar')
                ->icon('heroicon-o-printer')
                ->color('gray')
                ->url(route('laporan-masuk-keluar-tamu'))
                ->openUrlInNewTab(),
            CreateAction::make(),
        ];
    }
}
