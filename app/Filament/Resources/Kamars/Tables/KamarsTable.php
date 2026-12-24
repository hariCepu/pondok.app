<?php

namespace App\Filament\Resources\Kamars\Tables;

use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\RecordActionsPosition;
use Filament\Tables\Table;

class KamarsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('nama_kamar')
                    ->label('NAMA KAMAR')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('tipeKamar.nama')
                    ->label('TIPE KAMAR')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'VIP' => 'warning',
                        default => 'gray',
                    }),

                TextColumn::make('statusKamar.nama')
                    ->label('STATUS')
                    ->badge()
                    ->color(fn ($record) => $record->statusKamar?->warna),

                TextColumn::make('kategoriTamu.nama')
                    ->label('KATEGORI')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('keterangan')
                    ->label('KETERANGAN')
                    ->limit(30),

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
