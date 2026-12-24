<?php

namespace App\Filament\Resources\KelompokKebersihans\Tables;

use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\RecordActionsPosition;
use Filament\Tables\Table;

class KelompokKebersihansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('nama')
                    ->label('KELOMPOK')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('fasilitas_count')
                    ->label('JML FASILITAS')
                    ->counts('fasilitas'),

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
