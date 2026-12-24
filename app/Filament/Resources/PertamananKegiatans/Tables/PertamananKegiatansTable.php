<?php

namespace App\Filament\Resources\PertamananKegiatans\Tables;

use App\Models\PertamananKegiatan;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Enums\Alignment;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\RecordActionsPosition;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PertamananKegiatansTable
{
    public static function configure(Table $table): Table
    {
        return $table

            ->columns([

                TextColumn::make('no')
                    ->label('NO')
                    ->state(fn ($record, $rowLoop) => $rowLoop->iteration)
                    ->alignment(Alignment::Center),

                TextColumn::make('tanggal')
                    ->label('TANGGAL')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('lokasi.nama')
                    ->label('LOKASI')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('jenis_kegiatan')
                    ->label('JENIS KEGIATAN')
                    ->formatStateUsing(fn (?string $state) => $state ? (PertamananKegiatan::jenisKegiatanLabels()[$state] ?? $state) : '-')
                    ->badge()
                    ->color('info')
                    ->sortable(),

                TextColumn::make('nama_tanaman')
                    ->label('TANAMAN / OBJEK')
                    ->searchable()
                    ->placeholder('-'),

                TextColumn::make('petugas')
                    ->label('PETUGAS')
                    ->placeholder('-'),

                TextColumn::make('jam_kegiatan')
                    ->label('WAKTU')
                    ->state(fn ($record) => ($record->jam_mulai ? $record->jam_mulai->format('H:i') : '-') . ' - ' . ($record->jam_selesai ? $record->jam_selesai->format('H:i') : '-')),

                ImageColumn::make('dokumentasi')
                    ->label('FOTO')
                    ->disk('public')
                    ->circular()
                    ->height(40)
                    ->placeholder('-'),

            ])

            ->filters([

                SelectFilter::make('lokasi_id')
                    ->label('Lokasi')
                    ->relationship('lokasi', 'nama'),

                SelectFilter::make('jenis_kegiatan')
                    ->label('Jenis Kegiatan')
                    ->options(PertamananKegiatan::jenisKegiatanLabels()),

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
