<?php

namespace App\Filament\Resources\AturanKafarahs\Tables;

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

class AturanKafarahsTable
{
    public static function configure(Table $table): Table
    {
        return $table

            ->columns([

                TextColumn::make('no')
                    ->label('NO')
                    ->state(fn ($record, $rowLoop) => $rowLoop->iteration)
                    ->alignment(Alignment::Center),

                TextColumn::make('jenisPelanggaran.nama')
                    ->label('JENIS PELANGGARAN')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('konsekuensi')
                    ->label('KONSEKUENSI')
                    ->limit(40)
                    ->toggleable(),

                TextColumn::make('bentuk_pembinaan')
                    ->label('BENTUK PEMBINAAN')
                    ->searchable(),

                TextColumn::make('poin_batas')
                    ->label('POIN / BATAS')
                    ->alignment(Alignment::Center)
                    ->badge()
                    ->color('info'),

                TextColumn::make('tanggal_mulai')
                    ->label('MULAI BERLAKU')
                    ->date('d M Y')
                    ->toggleable(),

                IconColumn::make('aktif')
                    ->label('AKTIF')
                    ->boolean()
                    ->alignment(Alignment::Center),

            ])

            ->filters([
                SelectFilter::make('jenis_pelanggaran_id')
                    ->label('Jenis Pelanggaran')
                    ->relationship('jenisPelanggaran', 'nama')
                    ->searchable()
                    ->preload(),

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

            ->defaultSort('jenis_pelanggaran_id')

            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
