<?php

namespace App\Filament\Resources\Pembinaans\Tables;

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
use Filament\Tables\Table;

class PembinaansTable
{
    public static function configure(Table $table): Table
    {
        return $table

            ->columns([

                TextColumn::make('no')
                    ->label('NO')
                    ->state(fn ($record, $rowLoop) => $rowLoop->iteration)
                    ->alignment(Alignment::Center),

                TextColumn::make('santri.nama')
                    ->label('SANTRI')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('pelanggaran.jenisPelanggaran.nama')
                    ->label('PELANGGARAN')
                    ->searchable(),

                TextColumn::make('aturanKafarah.bentuk_pembinaan')
                    ->label('BENTUK PEMBINAAN')
                    ->searchable(),

                TextColumn::make('pembina.nama')
                    ->label('PEMBINA')
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('tanggal')
                    ->label('TANGGAL')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('status')
                    ->label('STATUS')
                    ->badge()
                    ->formatStateUsing(fn ($state) => ucfirst(str_replace('_', ' ', $state)))
                    ->color(fn (string $state): string => match ($state) {
                        'belum_dilaksanakan' => 'warning',
                        'proses' => 'info',
                        'selesai' => 'success',
                        'dibatalkan' => 'gray',
                        default => 'gray',
                    }),

                IconColumn::make('verifikasi')
                    ->label('VERIFIKASI')
                    ->boolean()
                    ->alignment(Alignment::Center),

            ])

            ->filters([
                SelectFilter::make('santri_id')
                    ->label('Santri')
                    ->relationship('santri', 'nama')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'belum_dilaksanakan' => 'Belum Dilaksanakan',
                        'proses' => 'Proses',
                        'selesai' => 'Selesai',
                        'dibatalkan' => 'Dibatalkan',
                    ]),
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
