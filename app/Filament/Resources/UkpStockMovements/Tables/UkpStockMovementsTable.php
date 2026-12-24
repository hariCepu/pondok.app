<?php

namespace App\Filament\Resources\UkpStockMovements\Tables;

use App\Models\UkpStockMovement;
use Filament\Actions\ViewAction;
use Filament\Support\Enums\Alignment;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class UkpStockMovementsTable
{
    public static function configure(Table $table): Table
    {
        return $table

            ->columns([

                TextColumn::make('no')
                    ->label('NO')
                    ->state(fn ($record, $rowLoop) => $rowLoop->iteration)
                    ->alignment(Alignment::Center),

                TextColumn::make('obat.nama')
                    ->label('OBAT')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('unit.nama')
                    ->label('UNIT UKP')
                    ->sortable(),

                TextColumn::make('tanggal')
                    ->label('TANGGAL')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('jenis')
                    ->label('JENIS')
                    ->badge()
                    ->formatStateUsing(fn ($state) => UkpStockMovement::jenisLabels()[$state] ?? $state)
                    ->color(fn (string $state): string => match ($state) {
                        'masuk' => 'success',
                        'keluar', 'rusak', 'kadaluarsa' => 'danger',
                        'pemberian_pasien' => 'warning',
                        'transfer_masuk', 'transfer_keluar' => 'info',
                        default => 'gray',
                    }),

                TextColumn::make('jumlah_masuk')
                    ->label('MASUK'),

                TextColumn::make('jumlah_keluar')
                    ->label('KELUAR'),

                TextColumn::make('stok_sebelum')
                    ->label('STOK SEBELUM'),

                TextColumn::make('stok_sesudah')
                    ->label('STOK SESUDAH'),

                TextColumn::make('keterangan')
                    ->label('KETERANGAN')
                    ->limit(50),

            ])

            ->filters([

                SelectFilter::make('unit_ukp_id')
                    ->label('Unit UKP')
                    ->relationship('unit', 'nama'),

                SelectFilter::make('jenis')
                    ->options(UkpStockMovement::jenisLabels()),

            ])

            ->recordActions([
                ViewAction::make(),
            ])

            ->striped()

            ->defaultSort('tanggal', 'desc');
    }
}