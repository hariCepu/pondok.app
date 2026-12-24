<?php

namespace App\Filament\Resources\UkpRawatJalans\Tables;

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

class UkpRawatJalansTable
{
    public static function configure(Table $table): Table
    {
        return $table

            ->columns([

                TextColumn::make('no')
                    ->label('NO')
                    ->state(fn ($record, $rowLoop) => $rowLoop->iteration)
                    ->alignment(Alignment::Center),

                TextColumn::make('pasienKesehatan.nama_lengkap')
                    ->label('NAMA PASIEN')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('unit.nama')
                    ->label('UNIT UKP')
                    ->sortable(),

                TextColumn::make('status')
                    ->label('STATUS')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state === 'selesai' ? 'Selesai' : 'Proses')
                    ->color(fn (string $state): string => $state === 'selesai' ? 'success' : 'warning'),

                TextColumn::make('jadwal_kontrol')
                    ->label('JADWAL KONTROL')
                    ->date('d M Y')
                    ->sortable(),

            ])

            ->filters([

                SelectFilter::make('unit_ukp_id')
                    ->label('Unit UKP')
                    ->relationship('unit', 'nama'),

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