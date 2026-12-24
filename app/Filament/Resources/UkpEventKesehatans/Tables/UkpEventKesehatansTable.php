<?php

namespace App\Filament\Resources\UkpEventKesehatans\Tables;

use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Enums\Alignment;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\RecordActionsPosition;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;

class UkpEventKesehatansTable
{
    public static function configure(Table $table): Table
    {
        return $table

            ->columns([

                TextColumn::make('no')
                    ->label('NO')
                    ->state(fn ($record, $rowLoop) => $rowLoop->iteration)
                    ->alignment(Alignment::Center),

                TextColumn::make('nama_event')
                    ->label('NAMA EVENT')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('kegiatan.nama')
                    ->label('MASTER KEGIATAN')
                    ->placeholder('-'),

                TextColumn::make('tanggal_event')
                    ->label('TANGGAL')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('lokasi_event')
                    ->label('LOKASI')
                    ->placeholder('-'),

                TextColumn::make('penanggungJawab.nama')
                    ->label('PENANGGUNG JAWAB')
                    ->placeholder('-'),

                TextColumn::make('aktif')
                    ->label('AKTIF')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state ? 'Aktif' : 'Nonaktif')
                    ->color(fn ($state) => $state ? 'success' : 'gray'),

            ])

            ->filters([
                Filter::make('akan_datang')
                    ->label('Akan Datang')
                    ->query(fn ($query) => $query->whereDate('tanggal_event', '>=', today())),
            ])

            ->recordActions([
                ActionGroup::make([
                    ViewAction::make(),
                    EditAction::make(),
                ]),
            ])

            ->recordActionsPosition(RecordActionsPosition::BeforeColumns)

            ->striped()

            ->defaultSort('tanggal_event', 'desc')

            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
