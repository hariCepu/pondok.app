<?php

namespace App\Filament\Resources\ChecklistKebersihans\Pages;

use App\Filament\Resources\ChecklistKebersihans\ChecklistKebersihanResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListChecklistKebersihans extends ListRecords
{
    protected static string $resource = ChecklistKebersihanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('cetakLaporan')
                ->label('Cetak Laporan')
                ->icon('heroicon-o-printer')
                ->color('gray')
                ->url(route('laporan-kebersihan'))
                ->openUrlInNewTab(),
            CreateAction::make(),
        ];
    }
}
