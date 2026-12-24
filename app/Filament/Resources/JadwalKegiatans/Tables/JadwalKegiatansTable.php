<?php

namespace App\Filament\Resources\JadwalKegiatans\Tables;

use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Enums\Alignment;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\RecordActionsPosition;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class JadwalKegiatansTable
{
    public static function configure(Table $table): Table
    {
        return $table

            ->columns([

                TextColumn::make('no')
                    ->label('NO')
                    ->state(fn ($record, $rowLoop) => $rowLoop->iteration)
                    ->alignment(Alignment::Center),

                TextColumn::make('kegiatan.nama')
                    ->label('KEGIATAN')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('hari')
                    ->label('HARI')
                    ->formatStateUsing(fn ($state) => ucfirst($state))
                    ->badge()
                    ->color('info'),

                TextColumn::make('jam_mulai')
                    ->label('JAM MULAI')
                    ->time('H:i'),

                TextColumn::make('jam_selesai')
                    ->label('JAM SELESAI')
                    ->time('H:i'),

                TextColumn::make('guru.nama')
                    ->label('PEMBINA')
                    ->searchable(),

                TextColumn::make('kamarSantri.nama_kamar')
                    ->label('KELAS / KELOMPOK')
                    ->badge(),

                IconColumn::make('aktif')
                    ->label('AKTIF')
                    ->boolean()
                    ->alignment(Alignment::Center),

            ])

            ->filters([
                SelectFilter::make('kegiatan_id')
                    ->label('Kegiatan')
                    ->relationship('kegiatan', 'nama')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('hari')
                    ->label('Hari')
                    ->options([
                        'senin' => 'Senin',
                        'selasa' => 'Selasa',
                        'rabu' => 'Rabu',
                        'kamis' => 'Kamis',
                        'jumat' => 'Jumat',
                        'sabtu' => 'Sabtu',
                        'minggu' => 'Minggu',
                    ]),

                TernaryFilter::make('aktif')
                    ->label('Aktif'),
            ])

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
            ])

            ->defaultSort('hari');
    }
}
