<?php

namespace App\Filament\Resources\Tamus\Pages;

use App\Filament\Resources\Tamus\TamuResource;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewTamu extends ViewRecord
{
    protected static string $resource = TamuResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('printIdCard')
                ->label('Cetak ID Card')
                ->icon('heroicon-o-printer')
                ->color('gray')
                ->url(fn () => route('id-card', $this->record))
                ->openUrlInNewTab(),
            EditAction::make(),
        ];
    }
}
