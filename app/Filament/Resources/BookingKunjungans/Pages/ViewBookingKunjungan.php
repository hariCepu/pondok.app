<?php

namespace App\Filament\Resources\BookingKunjungans\Pages;

use App\Filament\Resources\BookingKunjungans\BookingKunjunganResource;
use App\Filament\Resources\TamuRombongans\TamuRombonganResource;
use App\Models\TamuRombongan;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;

class ViewBookingKunjungan extends ViewRecord
{
    protected static string $resource = BookingKunjunganResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('checkin')
                ->label(fn (): string => $this->record->tamuRombongan ? 'Sudah Diproses' : 'Proses ke Tamu Rombongan')
                ->icon('heroicon-o-arrow-right-circle')
                ->color(fn (): string => $this->record->tamuRombongan ? 'gray' : 'success')
                ->disabled(fn (): bool => (bool) $this->record->tamuRombongan)
                ->action(function () {
                    $record = $this->record;

                    $tamuRombongan = TamuRombongan::create([
                        'booking_kunjungan_id' => $record->id,
                        'nama_rombongan' => $record->nama_rombongan,
                        'ketua_rombongan' => $record->ketua_rombongan,
                        'nomor_hp_ketua' => $record->nomor_hp_ketua,
                        'asal' => $record->asal,
                        'jumlah_tamu' => $record->total_tamu,
                        'jumlah_laki_dewasa' => $record->jumlah_laki_dewasa,
                        'jumlah_wanita_dewasa' => $record->jumlah_wanita_dewasa,
                        'jumlah_anak_anak' => $record->jumlah_anak_anak,
                        'kode_qrcodes' => [],
                        'status_kunjungan' => 'Menunggu',
                    ]);

                    Notification::make()
                        ->title('Berhasil diproses ke Tamu Rombongan')
                        ->success()
                        ->send();

                    return redirect(TamuRombonganResource::getUrl('edit', [
                        'record' => $tamuRombongan,
                    ]));
                })
                ->requiresConfirmation()
                ->modalHeading('Proses ke Tamu Rombongan')
                ->modalDescription('Apakah Anda yakin ingin memproses booking ini menjadi data tamu rombongan? Data akan disalin ke form Tamu Rombongan untuk dilengkapi.')
                ->modalSubmitActionLabel('Ya, Proses'),
            EditAction::make(),
        ];
    }
}
