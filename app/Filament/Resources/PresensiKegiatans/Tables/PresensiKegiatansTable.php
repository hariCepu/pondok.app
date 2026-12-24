<?php

namespace App\Filament\Resources\PresensiKegiatans\Tables;

use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Enums\Alignment;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\RecordActionsPosition;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PresensiKegiatansTable
{
    public static function configure(Table $table): Table
    {
        return $table

            ->columns([

                TextColumn::make('no')
                    ->label('NO')
                    ->state(fn ($record, $rowLoop) => $rowLoop->iteration)
                    ->alignment(Alignment::Center),

                TextColumn::make('santri.nama')
                    ->label('SANTRI')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('santri.nis')
                    ->label('NIS')
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('jadwalKegiatan.kegiatan.nama')
                    ->label('KEGIATAN')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('jadwalKegiatan.hari')
                    ->label('HARI')
                    ->formatStateUsing(fn ($state) => ucfirst($state))
                    ->badge()
                    ->color('info'),

                TextColumn::make('tanggal')
                    ->label('TANGGAL')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('jam_presensi')
                    ->label('JAM PRESENSI')
                    ->time('H:i'),

                TextColumn::make('status')
                    ->label('STATUS')
                    ->badge()
                    ->formatStateUsing(fn ($state) => ucfirst(str_replace('_', ' ', $state)))
                    ->color(fn (string $state): string => match ($state) {
                        'hadir' => 'success',
                        'terlambat' => 'warning',
                        'izin' => 'info',
                        'sakit' => 'danger',
                        'tidak_hadir' => 'gray',
                        default => 'gray',
                    }),

                TextColumn::make('metode')
                    ->label('METODE')
                    ->badge()
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'rfid' => 'RFID',
                        'qrcode' => 'QR',
                        'manual' => 'Manual',
                        default => ucfirst($state),
                    })
                    ->color('gray'),

            ])

            ->filters([
                SelectFilter::make('jadwal_kegiatan_id')
                    ->label('Jadwal Kegiatan')
                    ->relationship('jadwalKegiatan', 'id', fn ($query) => $query)
                    ->searchable()
                    ->preload(),

                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'hadir' => 'Hadir',
                        'terlambat' => 'Terlambat',
                        'izin' => 'Izin',
                        'sakit' => 'Sakit',
                        'tidak_hadir' => 'Tidak Hadir',
                    ]),

                SelectFilter::make('metode')
                    ->label('Metode')
                    ->options([
                        'manual' => 'Manual',
                        'rfid' => 'RFID',
                        'qrcode' => 'QR Code',
                    ]),
            ])

            ->recordActions([
                ActionGroup::make([
                    ViewAction::make(),
                    EditAction::make(),
                ]),
            ])

            ->recordActionsPosition(RecordActionsPosition::BeforeColumns)

            ->striped()

            ->defaultSort('tanggal', 'desc')

            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
