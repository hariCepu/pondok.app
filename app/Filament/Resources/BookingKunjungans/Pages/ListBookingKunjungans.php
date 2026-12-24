<?php

namespace App\Filament\Resources\BookingKunjungans\Pages;

use App\Filament\Resources\BookingKunjungans\BookingKunjunganResource;
use App\Models\BookingKunjungan;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\EmbeddedTable;
use Filament\Schemas\Components\Html;
use Filament\Schemas\Components\RenderHook;
use Filament\Schemas\Schema;
use Filament\View\PanelsRenderHook;

class ListBookingKunjungans extends ListRecords
{
    protected static string $resource = BookingKunjunganResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('cetakLaporan')
                ->label('Cetak Laporan')
                ->icon('heroicon-o-printer')
                ->color('gray')
                ->url(route('laporan-booking'))
                ->openUrlInNewTab(),
            CreateAction::make(),
        ];
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                Html::make(function () {
                    $totalBooking = BookingKunjungan::count();
                    $totalTamu = BookingKunjungan::sum('total_tamu');
                    $totalLaki = BookingKunjungan::sum('jumlah_laki_dewasa');
                    $totalWanita = BookingKunjungan::sum('jumlah_wanita_dewasa');
                    $totalAnak = BookingKunjungan::sum('jumlah_anak_anak');

                    return view('booking-stats-summary', compact(
                        'totalBooking', 'totalTamu', 'totalLaki', 'totalWanita', 'totalAnak'
                    ))->render();
                }),
                $this->getTabsContentComponent(),
                RenderHook::make(PanelsRenderHook::RESOURCE_PAGES_LIST_RECORDS_TABLE_BEFORE),
                EmbeddedTable::make(),
                RenderHook::make(PanelsRenderHook::RESOURCE_PAGES_LIST_RECORDS_TABLE_AFTER),
            ]);
    }
}
