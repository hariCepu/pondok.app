<?php

namespace App\Filament\Resources\UkpObats\Tables;

use App\Models\UkpObat;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\Alignment;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\RecordActionsPosition;
use Filament\Tables\Table;

class UkpObatsTable
{
    public static function configure(Table $table): Table
    {
        return $table

            ->columns([

                TextColumn::make('no')
                    ->label('NO')
                    ->state(fn ($record, $rowLoop) => $rowLoop->iteration)
                    ->alignment(Alignment::Center),

                TextColumn::make('kode')
                    ->label('KODE')
                    ->searchable(),

                TextColumn::make('nama')
                    ->label('NAMA OBAT')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('unit.nama')
                    ->label('UNIT / GUDANG'),

                TextColumn::make('kategori')
                    ->label('KATEGORI')
                    ->placeholder('-'),

                TextColumn::make('stok')
                    ->label('STOK')
                    ->alignRight()
                    ->badge()
                    ->color(fn (UkpObat $record) => $record->stok <= $record->stok_minimum
                        ? 'danger'
                        : ($record->stok <= ($record->stok_minimum * 2) ? 'warning' : 'success'))
                    ->formatStateUsing(fn (UkpObat $record) => number_format($record->stok, $record->satuan ? 0 : 2)),

                TextColumn::make('satuan')
                    ->label('SATUAN')
                    ->placeholder('-'),

                TextColumn::make('tanggal_kadaluarsa')
                    ->label('KADALUARSA')
                    ->date('d M Y')
                    ->placeholder('-'),

                TextColumn::make('aktif')
                    ->label('AKTIF')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state ? 'Aktif' : 'Nonaktif')
                    ->color(fn ($state) => $state ? 'success' : 'gray'),

            ])

            ->recordActions([
                ActionGroup::make([
                    ViewAction::make(),
                    EditAction::make(),
                ]),
            ])

            ->recordActionsPosition(RecordActionsPosition::BeforeColumns)

            ->striped()

            ->defaultSort('nama', 'asc')

            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
