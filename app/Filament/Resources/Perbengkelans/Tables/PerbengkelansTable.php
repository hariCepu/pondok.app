<?php

namespace App\Filament\Resources\Perbengkelans\Tables;

use App\Models\Perbengkelan;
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

class PerbengkelansTable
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

                TextColumn::make('jenisPerbaikan.nama')
                    ->label('JENIS PERBAIKAN')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('kategori_bengkel')
                    ->label('BENGKEL')
                    ->formatStateUsing(fn (string $state) => Perbengkelan::kategoriLabels()[$state] ?? $state)
                    ->badge()
                    ->color(fn (string $state) => $state === Perbengkelan::KATEGORI_INTERNAL ? 'success' : 'warning'),

                TextColumn::make('biaya')
                    ->label('BIAYA')
                    ->money('IDR')
                    ->sortable()
                    ->alignment(Alignment::End)
                    ->summarize(
                        Sum::make('total-biaya')
                            ->label('TOTAL BIAYA')
                            ->money('IDR'),
                    ),

                TextColumn::make('status')
                    ->label('STATUS')
                    ->formatStateUsing(fn (string $state) => Perbengkelan::statusLabels()[$state] ?? $state)
                    ->badge()
                    ->color(fn (string $state) => match ($state) {
                        Perbengkelan::STATUS_SELESAI => 'success',
                        Perbengkelan::STATUS_PROSES => 'warning',
                        default => 'gray',
                    })
                    ->sortable(),

                TextColumn::make('penanggungJawab.nama')
                    ->label('PJ')
                    ->placeholder('-'),

            ])

            ->filters([

                SelectFilter::make('status')
                    ->label('Status')
                    ->options(Perbengkelan::statusLabels()),

                SelectFilter::make('kategori_bengkel')
                    ->label('Kategori Bengkel')
                    ->options(Perbengkelan::kategoriLabels()),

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