<?php

namespace App\Filament\Resources\Kendaraans\Tables;

use App\Models\Kendaraan;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Enums\Alignment;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\RecordActionsPosition;
use Filament\Tables\Table;

class KendaraansTable
{
    public static function configure(Table $table): Table
    {
        return $table

            ->columns([

                TextColumn::make('no')
                    ->label('NO')
                    ->state(fn ($record, $rowLoop) => $rowLoop->iteration)
                    ->alignment(Alignment::Center),

                TextColumn::make('no_plat')
                    ->label('NO. PLAT')
                    ->badge()
                    ->color('primary')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('merk')
                    ->label('MERK / NAMA')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('jenis_kendaraan')
                    ->label('JENIS')
                    ->formatStateUsing(fn ($state) => Kendaraan::jenisLabels()[$state] ?? $state)
                    ->badge()
                    ->color('info')
                    ->sortable(),

                TextColumn::make('tahun')
                    ->label('TAHUN')
                    ->sortable()
                    ->placeholder('-'),

                TextColumn::make('warna')
                    ->label('WARNA')
                    ->placeholder('-'),

                TextColumn::make('km_terakhir')
                    ->label('KM')
                    ->suffix(' km')
                    ->sortable()
                    ->placeholder('-'),

                TextColumn::make('aktif')
                    ->label('STATUS')
                    ->formatStateUsing(fn ($state) => $state ? 'Aktif' : 'Nonaktif')
                    ->badge()
                    ->color(fn ($state) => $state ? 'success' : 'gray'),

            ])

            ->filters([])

            ->recordActions([
                ActionGroup::make([
                    ViewAction::make(),
                    EditAction::make(),
                ]),
            ])

            ->recordActionsPosition(RecordActionsPosition::BeforeColumns)

            ->striped()

            ->defaultSort('aktif', 'desc')

            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}