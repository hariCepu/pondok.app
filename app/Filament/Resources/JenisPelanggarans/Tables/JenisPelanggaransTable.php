<?php

namespace App\Filament\Resources\JenisPelanggarans\Tables;

use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Enums\Alignment;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\RecordActionsPosition;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class JenisPelanggaransTable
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
                    ->label('NAMA PELANGGARAN')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('kategori')
                    ->label('KATEGORI')
                    ->searchable()
                    ->badge(),

                TextColumn::make('tingkat')
                    ->label('TINGKAT')
                    ->badge()
                    ->formatStateUsing(fn ($state) => ucfirst($state ?? '-'))
                    ->color(fn (string $state): string => match ($state) {
                        'ringan' => 'info',
                        'sedang' => 'warning',
                        'berat' => 'danger',
                        default => 'gray',
                    }),

                TextColumn::make('poin')
                    ->label('POIN')
                    ->alignment(Alignment::Center),

                IconColumn::make('aktif')
                    ->label('AKTIF')
                    ->boolean()
                    ->alignment(Alignment::Center),

            ])

            ->filters([
                TernaryFilter::make('aktif')
                    ->label('Aktif'),

                SelectFilter::make('tingkat')
                    ->label('Tingkat')
                    ->options([
                        'ringan' => 'Ringan',
                        'sedang' => 'Sedang',
                        'berat' => 'Berat',
                    ]),
            ])

            ->recordActions([
                ActionGroup::make([
                    ViewAction::make(),
                    EditAction::make(),
                ]),
            ])

            ->recordActionsPosition(RecordActionsPosition::BeforeColumns)

            ->striped()

            ->defaultSort('nama')

            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
