<?php

namespace App\Filament\Resources\ChecklistKebersihans\Tables;

use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\RecordActionsPosition;
use Filament\Tables\Table;

class ChecklistKebersihansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('kelompok.nama')
                    ->label('KELOMPOK')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('tanggal')
                    ->label('TANGGAL')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('periode')
                    ->label('PERIODE')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'harian' => 'success',
                        'mingguan' => 'warning',
                        'bulanan' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'harian' => 'Harian',
                        'mingguan' => 'Mingguan',
                        'bulanan' => 'Bulanan',
                        default => ucfirst($state),
                    })
                    ->sortable(),

                TextColumn::make('koordinator')
                    ->label('KOORDINATOR')
                    ->searchable(),

                ImageColumn::make('foto')
                    ->label('FOTO')
                    ->disk('public')
                    ->toggleable()
                    ->height(40),

                TextColumn::make('items_count')
                    ->label('DI CEK')
                    ->counts('items'),

                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i'),

            ])

            ->filters([
                //
            ])

            ->recordActions([
                ActionGroup::make(
                    [
                        ViewAction::make(),
                        EditAction::make(),
                    ]
                ),

            ])

            ->recordActionsPosition(RecordActionsPosition::BeforeColumns)

            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
