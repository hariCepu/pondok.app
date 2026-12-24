<?php

namespace App\Filament\Resources\Gurus\Tables;

use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Enums\Alignment;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\RecordActionsPosition;
use Filament\Tables\Table;

class GurusTable
{
    public static function configure(Table $table): Table
    {
        return $table

            ->columns([

                TextColumn::make('no')
                    ->label('NO')
                    ->state(fn ($record, $rowLoop) => $rowLoop->iteration)
                    ->alignment(Alignment::Center),

                TextColumn::make('nama')
                    ->label('NAMA')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('jabatan')
                    ->label('JABATAN')
                    ->searchable()
                    ->badge(),

                TextColumn::make('posisis.nama')
                    ->label('POSISI')
                    ->badge()
                    ->color('info')
                    ->placeholder('-'),

                TextColumn::make('posisiPenguruses.nama')
                    ->label('POSISI PENGURUS')
                    ->badge()
                    ->color('success')
                    ->placeholder('-'),

                TextColumn::make('telepon')
                    ->label('TELEPON')
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('jadwal_kegiatans_count')
                    ->label('JML JADWAL')
                    ->counts('jadwalKegiatans')
                    ->alignment(Alignment::Center)
                    ->badge()
                    ->color('info'),

                IconColumn::make('aktif')
                    ->label('AKTIF')
                    ->boolean()
                    ->alignment(Alignment::Center),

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

            ->defaultSort('nama');
    }
}
