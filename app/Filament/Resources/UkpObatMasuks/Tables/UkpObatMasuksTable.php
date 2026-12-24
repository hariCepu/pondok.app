<?php

namespace App\Filament\Resources\UkpObatMasuks\Tables;

use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Enums\Alignment;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\RecordActionsPosition;
use Filament\Tables\Table;

class UkpObatMasuksTable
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

                TextColumn::make('jumlah')
                    ->label('JUMLAH')
                    ->sortable(),

                TextColumn::make('tanggal')
                    ->label('TANGGAL')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('sumber')
                    ->label('SUMBER')
                    ->searchable(),

            ])

            ->recordActions([
                ActionGroup::make([
                    ViewAction::make(),
                    EditAction::make(),
                ]),
            ])

            ->recordActionsPosition(RecordActionsPosition::BeforeColumns)

            ->striped()

            ->defaultSort('created_at', 'desc')

            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}