<?php

namespace App\Filament\Resources\UkpTransferObats\Tables;

use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Enums\Alignment;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\RecordActionsPosition;
use Filament\Tables\Table;

class UkpTransferObatsTable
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
                    ->searchable(),

                TextColumn::make('dariUnit.nama')
                    ->label('DARI UNIT'),

                TextColumn::make('keUnit.nama')
                    ->label('KE UNIT'),

                TextColumn::make('jumlah')
                    ->label('JUMLAH')
                    ->alignRight()
                    ->numeric(),

                TextColumn::make('tanggal')
                    ->label('TANGGAL')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('status')
                    ->label('STATUS')
                    ->badge()
                    ->formatStateUsing(fn ($state) => ucfirst($state ?? 'selesai'))
                    ->color(fn ($state) => $state === 'batal' ? 'danger' : 'success'),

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
                DeleteBulkAction::make(),
            ]);
    }
}
