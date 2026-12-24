<?php

namespace App\Filament\Resources\BookingKunjungans\Tables;

use App\Filament\Resources\TamuRombongans\TamuRombonganResource;
use App\Models\BookingKunjungan;
use App\Models\TamuRombongan;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\RecordActionsPosition;
use Filament\Tables\Table;

class BookingKunjungansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('nama_rombongan')
                    ->label('NAMA ROMBONGAN')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('ketua_rombongan')
                    ->label('KETUA')
                    ->searchable(),

                TextColumn::make('nomor_hp_ketua')
                    ->label('NO. HP'),

                TextColumn::make('asal')
                    ->label('ASAL')
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('total_tamu')
                    ->label('TOTAL TAMU')
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('TGL BOOKING')
                    ->dateTime('d M Y H:i')
                    ->sortable(),

                TextColumn::make('tamuRombongan.status_kunjungan')
                    ->label('STATUS')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Menunggu' => 'warning',
                        'Masuk' => 'success',
                        'Selesai' => 'info',
                        default => 'gray',
                    })
                    ->placeholder('Belum diproses'),

            ])

            ->filters([])

            ->recordActions([
                ActionGroup::make(
                    [
                        Action::make('checkin')
                            ->label(fn (BookingKunjungan $record): string => $record->tamuRombongan ? 'Sudah Diproses' : 'Proses ke Tamu')
                            ->icon('heroicon-o-arrow-right-circle')
                            ->color(fn (BookingKunjungan $record): string => $record->tamuRombongan ? 'gray' : 'success')
                            ->disabled(fn (BookingKunjungan $record): bool => (bool) $record->tamuRombongan)
                            ->action(function (BookingKunjungan $record) {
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
                        ViewAction::make(),
                        EditAction::make(),
                    ]
                ),

            ])

            ->recordActionsPosition(RecordActionsPosition::BeforeColumns)

            ->striped()

            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
