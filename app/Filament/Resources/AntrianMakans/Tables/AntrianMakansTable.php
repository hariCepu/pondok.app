<?php

namespace App\Filament\Resources\AntrianMakans\Tables;

use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\RecordActionsPosition;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class AntrianMakansTable
{
    public static function configure(Table $table): Table
    {
        return $table

            ->columns([

                TextColumn::make('id')
                    ->label('#')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('jadwalMakan.nama')
                    ->label('JADWAL')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('kategori')
                    ->label('KATEGORI')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'santri' => 'info',
                        'pengurus' => 'warning',
                        'tamu_umum' => 'success',
                        'tamu_vvip' => 'danger',
                    })
                    ->toggleable(),

                TextColumn::make('nama')
                    ->label('NAMA')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('santri.nama')
                    ->label('SANTRI')
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('tamu.nama_tamu')
                    ->label('TAMU')
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('qrcode')
                    ->label('QR CODE')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->extraAttributes(['style' => 'font-family: monospace; font-size: 11px;']),

                TextColumn::make('nomor_rfid')
                    ->label('RFID')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->extraAttributes(['style' => 'font-family: monospace; font-size: 11px;']),

                TextColumn::make('scanned_at')
                    ->label('TANGGAL')
                    ->dateTime('d/m/Y')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('scanned_at')
                    ->label('JAM')
                    ->dateTime('H:i:s')
                    ->sortable()
                    ->toggleable(),

            ])

            ->filters([
                SelectFilter::make('jadwal_makan_id')
                    ->label('Jadwal Makan')
                    ->relationship('jadwalMakan', 'nama'),

                SelectFilter::make('kategori')
                    ->label('Kategori')
                    ->options([
                        'santri' => 'Santri',
                        'pengurus' => 'Pengurus',
                        'tamu_umum' => 'Tamu Umum',
                        'tamu_vvip' => 'Tamu VVIP',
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

            ->defaultSort('scanned_at', 'desc')

            ->defaultPaginationPageOption(25)

            ->selectable()

            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
