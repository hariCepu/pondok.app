<?php

namespace App\Filament\Resources\PencucianKendaraans\Tables;

use App\Models\PencucianKendaraan;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Enums\Alignment;
use Filament\Tables\Columns\Summarizers\Sum;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\RecordActionsPosition;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;

class PencucianKendaraansTable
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

                TextColumn::make('jenis_cuci')
                    ->label('JENIS CUCI')
                    ->formatStateUsing(fn (?string $state) => $state ? (PencucianKendaraan::jenisCuciLabels()[$state] ?? $state) : '-')
                    ->badge()
                    ->color('info')
                    ->sortable(),

                TextColumn::make('kategori_tempat')
                    ->label('TEMPAT')
                    ->formatStateUsing(fn (?string $state) => $state ? (PencucianKendaraan::kategoriTempatLabels()[$state] ?? $state) : '-')
                    ->badge()
                    ->color(fn (?string $state) => $state === PencucianKendaraan::TEMPAT_INTERNAL ? 'success' : 'warning'),

                TextColumn::make('biaya')
                    ->label('BIAYA')
                    ->money('IDR')
                    ->sortable()
                    ->alignment(Alignment::End)
                    ->summarize(
                        Sum::make('total-biaya-cuci')
                            ->label('TOTAL BIAYA PENCUCIAN')
                            ->money('IDR'),
                    ),

                TextColumn::make('petugas.nama')
                    ->label('PETUGAS')
                    ->searchable()
                    ->placeholder('-'),

                TextColumn::make('bukti_kwitansi')
                    ->label('BUKTI')
                    ->state(fn ($record) => $record->bukti_kwitansi ? 'Lihat' : '-')
                    ->color('primary')
                    ->icon(fn ($record) => $record->bukti_kwitansi ? 'heroicon-o-paper-clip' : null)
                    ->url(fn ($record) => $record->bukti_kwitansi
                        ? Storage::disk('public')->url($record->bukti_kwitansi)
                        : null)
                    ->openUrlInNewTab(),

            ])

            ->filters([

                SelectFilter::make('jenis_cuci')
                    ->label('Jenis Cuci')
                    ->options(PencucianKendaraan::jenisCuciLabels()),

                SelectFilter::make('kategori_tempat')
                    ->label('Kategori Tempat')
                    ->options(PencucianKendaraan::kategoriTempatLabels()),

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