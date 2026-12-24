<?php

namespace App\Filament\Resources\JadwalMakans\Tables;

use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\RecordActionsPosition;
use Filament\Tables\Table;

class JadwalMakansTable
{
    public static function configure(Table $table): Table
    {
        return $table

            ->columns([

                TextColumn::make('nama')
                    ->label('NAMA')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('jam_mulai')
                    ->label('JAM MULAI')
                    ->time('H:i'),

                TextColumn::make('jam_selesai')
                    ->label('JAM SELESAI')
                    ->time('H:i'),

                IconColumn::make('is_active')
                    ->label('AKTIF')
                    ->boolean(),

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
            ]);
    }
}
