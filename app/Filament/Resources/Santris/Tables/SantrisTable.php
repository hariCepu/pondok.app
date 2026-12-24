<?php

namespace App\Filament\Resources\Santris\Tables;

use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Enums\Alignment;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\RecordActionsPosition;
use Filament\Tables\Table;

class SantrisTable
{
    public static function configure(Table $table): Table
    {
        return $table

            ->columns([

                TextColumn::make('no')
                    ->label('NO')
                    ->state(fn ($record, $rowLoop) => $rowLoop->iteration)
                    ->extraCellAttributes(['class' => 'fi-ta-cell-santri-xl-no'])
                    ->alignment(Alignment::Center),

                TextColumn::make('nis')
                    ->label('NIS')
                    ->searchable(),

                TextColumn::make('nama')
                    ->label('NAMA')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('status.nama')
                    ->label('STATUS')
                    ->badge(),

                TextColumn::make('pelajar.nama')
                    ->label('PENDIDIKAN')
                    ->badge(),

                TextColumn::make('tipe_boarding_label')
                    ->label('BOARDING')
                    ->badge()
                    ->color('primary')
                    ->placeholder('-'),

                TextColumn::make('kamarSantri.nama_kamar')
                    ->label('KAMAR')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('info'),

                TextColumn::make('klasifikasiSantri.nama')
                    ->label('KLASIFIKASI')
                    ->badge()
                    ->color('warning')
                    ->placeholder('-')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('asal')
                    ->label('DAERAH')
                    ->searchable(),

                TextColumn::make('wali')
                    ->label('WALI')
                    ->searchable(),

                TextColumn::make('nomor_hp')
                    ->label('NO HP')
                    ->searchable(),

                ImageColumn::make('foto')
                    ->circular(),

                TextColumn::make('rfid')
                    ->label('RFID')
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('rfid_status')
                    ->label('RFID STATUS')
                    ->badge()
                    ->color(fn ($state) => $state === 'aktif' ? 'success' : 'danger'),

                TextColumn::make('qrcode_status')
                    ->label('QR STATUS')
                    ->badge()
                    ->color(fn ($state) => $state === 'aktif' ? 'success' : 'danger'),

                TextColumn::make('created_at')
                    ->label('TGL INPUT')
                    ->dateTime('d M Y')
                    ->sortable(),

            ])

            ->filters([])

            ->recordActions([
                ActionGroup::make([
                    ViewAction::make(),
                    EditAction::make(),
                ]),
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
