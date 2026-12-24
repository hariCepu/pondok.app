<?php

namespace App\Filament\Resources\AntrianMakans\Pages;

use App\Filament\Resources\AntrianMakans\AntrianMakanResource;
use App\Filament\Widgets\AntrianMakanStats;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAntrianMakans extends ListRecords
{
    protected static string $resource = AntrianMakanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('print')
                ->label('Cetak Laporan')
                ->icon('heroicon-o-printer')
                ->color('info')
                ->url(fn () => route('antrian-makan-print'))
                ->openUrlInNewTab(),
            CreateAction::make(),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            AntrianMakanStats::class,
        ];
    }
}
