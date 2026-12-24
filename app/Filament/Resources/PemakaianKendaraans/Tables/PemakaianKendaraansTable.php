<?php

namespace App\Filament\Resources\PemakaianKendaraans\Tables;

use App\Models\PemakaianKendaraan;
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

class PemakaianKendaraansTable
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

                TextColumn::make('keperluan')
                    ->label('KEPERLUAN')
                    ->searchable()
                    ->wrap()
                    ->limit(40),

                TextColumn::make('peminjam.nama')
                    ->label('PEMINJAM')
                    ->searchable()
                    ->placeholder('-'),

                TextColumn::make('sopir.nama')
                    ->label('SOPIR')
                    ->searchable()
                    ->placeholder('-'),

                TextColumn::make('jam_berangkat')
                    ->label('BERANGKAT')
                    ->time('H:i')
                    ->placeholder('-'),

                TextColumn::make('jam_kembali')
                    ->label('KEMBALI')
                    ->time('H:i')
                    ->placeholder('-'),

                TextColumn::make('km_awal')
                    ->label('KM AWAL')
                    ->alignment(Alignment::End)
                    ->placeholder('-'),

                TextColumn::make('km_akhir')
                    ->label('KM AKHIR')
                    ->alignment(Alignment::End)
                    ->placeholder('-'),

                TextColumn::make('status')
                    ->label('STATUS')
                    ->formatStateUsing(fn (?string $state) => $state ? (PemakaianKendaraan::statusLabels()[$state] ?? $state) : '-')
                    ->badge()
                    ->color(fn (?string $state) => $state === PemakaianKendaraan::STATUS_SELESAI ? 'success' : 'warning')
                    ->sortable(),

            ])

            ->filters([

                SelectFilter::make('status')
                    ->label('Status')
                    ->options(PemakaianKendaraan::statusLabels()),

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