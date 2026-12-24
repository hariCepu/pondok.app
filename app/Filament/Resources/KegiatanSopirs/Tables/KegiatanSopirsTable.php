<?php

namespace App\Filament\Resources\KegiatanSopirs\Tables;

use App\Models\KegiatanSopir;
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

class KegiatanSopirsTable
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

                TextColumn::make('kendaraan.no_plat')
                    ->label('KENDARAAN')
                    ->badge()
                    ->color('primary')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('jenis_kegiatan')
                    ->label('JENIS KEGIATAN')
                    ->formatStateUsing(fn (?string $state) => $state ? (KegiatanSopir::jenisKegiatanLabels()[$state] ?? $state) : '-')
                    ->badge()
                    ->color('info')
                    ->sortable(),

                TextColumn::make('tujuan')
                    ->label('TUJUAN')
                    ->searchable()
                    ->wrap()
                    ->limit(40),

                TextColumn::make('sopir.nama')
                    ->label('SOPIR')
                    ->searchable()
                    ->placeholder('-'),

                TextColumn::make('jam_berangkat')
                    ->label('BERANGKAT')
                    ->time('H:i')
                    ->placeholder('-'),

                TextColumn::make('jam_pulang')
                    ->label('PULANG')
                    ->time('H:i')
                    ->placeholder('-'),

                TextColumn::make('jarak_tempuh')
                    ->label('JARAK')
                    ->suffix(' km')
                    ->alignment(Alignment::End)
                    ->placeholder('-'),

            ])

            ->filters([

                SelectFilter::make('jenis_kegiatan')
                    ->label('Jenis Kegiatan')
                    ->options(KegiatanSopir::jenisKegiatanLabels()),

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