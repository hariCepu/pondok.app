<?php

namespace App\Filament\Resources\Pelanggarans\Tables;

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

class PelanggaransTable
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

                TextColumn::make('jenisPelanggaran.nama')
                    ->label('JENIS PELANGGARAN')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('jenisPelanggaran.tingkat')
                    ->label('TINGKAT')
                    ->badge()
                    ->formatStateUsing(fn ($state) => ucfirst($state ?? '-'))
                    ->color(fn (string $state): string => match ($state) {
                        'ringan' => 'info',
                        'sedang' => 'warning',
                        'berat' => 'danger',
                        default => 'gray',
                    }),

                TextColumn::make('jenisPelanggaran.poin')
                    ->label('POIN')
                    ->alignment(Alignment::Center)
                    ->badge()
                    ->color('danger'),

                TextColumn::make('tanggal')
                    ->label('TANGGAL')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('tampil_ke_wali')
                    ->label('PORTAL WALI')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state ? 'Tampil' : 'Internal')
                    ->color(fn ($state) => $state ? 'success' : 'gray')
                    ->alignCenter(),

            ])

            ->filters([
                SelectFilter::make('santri_id')
                    ->label('Santri')
                    ->relationship('santri', 'nama')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('jenis_pelanggaran_id')
                    ->label('Jenis Pelanggaran')
                    ->relationship('jenisPelanggaran', 'nama')
                    ->searchable()
                    ->preload(),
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
