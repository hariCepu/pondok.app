<?php

namespace App\Filament\Resources\ProgressPengajians\Tables;

use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Enums\Alignment;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\RecordActionsPosition;
use Filament\Tables\Table;

class ProgressPengajiansTable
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

                TextColumn::make('bidangPengajian.nama')
                    ->label('BIDANG')
                    ->badge()
                    ->searchable()
                    ->sortable(),

                TextColumn::make('posisi')
                    ->label('POSISI / CAPAIAN')
                    ->searchable()
                    ->limit(40),

                TextColumn::make('persentase')
                    ->label('PROGRESS')
                    ->badge()
                    ->color(fn ($state) => match (true) {
                        $state >= 75 => 'success',
                        $state >= 50 => 'warning',
                        default => 'info',
                    })
                    ->formatStateUsing(fn ($state) => $state === null ? '-' : $state.'%')
                    ->alignment(Alignment::Center),

                TextColumn::make('tanggal_update')
                    ->label('TGL UPDATE')
                    ->date('d M Y')
                    ->sortable(),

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

            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])

            ->defaultSort('tanggal_update', 'desc');
    }
}
