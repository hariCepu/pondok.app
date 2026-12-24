<?php

namespace App\Filament\Resources\PertamananKasKecils\Tables;

use App\Models\PertamananKasKecil;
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

class PertamananKasKecilsTable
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

                TextColumn::make('jenis')
                    ->label('JENIS')
                    ->formatStateUsing(fn ($state) => PertamananKasKecil::jenisLabels()[$state] ?? $state)
                    ->badge()
                    ->color(fn ($state) => $state === PertamananKasKecil::JENIS_DEBIT ? 'success' : 'danger')
                    ->sortable(),

                TextColumn::make('keterangan')
                    ->label('KETERANGAN / URAIAN')
                    ->searchable()
                    ->wrap()
                    ->limit(60),

                TextColumn::make('nominal')
                    ->label('NOMINAL')
                    ->money('IDR')
                    ->color(fn ($record) => $record->jenis === PertamananKasKecil::JENIS_DEBIT ? 'success' : 'danger')
                    ->sortable()
                    ->summarize([
                        Sum::make('total-debit')
                            ->label('TOTAL PEMASUKAN (DEBIT)')
                            ->money('IDR')
                            ->query(fn ($query) => $query->where('jenis', PertamananKasKecil::JENIS_DEBIT)),
                        Sum::make('total-kredit')
                            ->label('TOTAL PENGELUARAN (KREDIT)')
                            ->money('IDR')
                            ->query(fn ($query) => $query->where('jenis', PertamananKasKecil::JENIS_KREDIT)),
                    ]),

                TextColumn::make('saldo')
                    ->label('SALDO')
                    ->money('IDR')
                    ->color(fn ($state) => $state < 0 ? 'danger' : 'info')
                    ->sortable()
                    ->summarize(
                        Sum::make('saldo-akhir')
                            ->label('SALDO AKHIR')
                            ->money('IDR')
                            ->using(function ($query) {
                                $row = (clone $query)
                                    ->selectRaw(
                                        'COALESCE(SUM(CASE WHEN jenis = ? THEN nominal ELSE -nominal END), 0) AS v',
                                        [PertamananKasKecil::JENIS_DEBIT]
                                    )
                                    ->first();

                                return (float) ($row->v ?? 0);
                            }),
                    ),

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

                SelectFilter::make('jenis')
                    ->label('Jenis Transaksi')
                    ->options(PertamananKasKecil::jenisLabels()),

            ])

            ->recordActions([
                ActionGroup::make([
                    ViewAction::make(),
                    EditAction::make(),
                ]),
            ])

            ->recordActionsPosition(RecordActionsPosition::BeforeColumns)

            ->striped()

            ->defaultSort('tanggal')

            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
