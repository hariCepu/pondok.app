<?php

namespace App\Filament\Resources\PertamananLokasis\Tables;

use App\Models\PertamananLokasi;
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

class PertamananLokasisTable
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
                    ->label('NAMA LOKASI')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('primary'),

                TextColumn::make('jenis_lokasi')
                    ->label('JENIS LOKASI')
                    ->formatStateUsing(fn (?string $state) => $state ? (PertamananLokasi::jenisLokasiLabels()[$state] ?? $state) : '-')
                    ->badge()
                    ->color('info')
                    ->sortable(),

                TextColumn::make('luas')
                    ->label('LUAS')
                    ->placeholder('-'),

                TextColumn::make('kegiatans_count')
                    ->label('KEGIATAN')
                    ->counts('kegiatans')
                    ->alignment(Alignment::Center),

                TextColumn::make('hasils_count')
                    ->label('HASIL')
                    ->counts('hasils')
                    ->alignment(Alignment::Center),

                TextColumn::make('aktif')
                    ->label('STATUS')
                    ->formatStateUsing(fn ($state) => $state ? 'Aktif' : 'Nonaktif')
                    ->badge()
                    ->color(fn ($state) => $state ? 'success' : 'gray'),

            ])

            ->filters([

                SelectFilter::make('jenis_lokasi')
                    ->label('Jenis Lokasi')
                    ->options(PertamananLokasi::jenisLokasiLabels()),

            ])

            ->recordActions([
                ActionGroup::make([
                    ViewAction::make(),
                    EditAction::make(),
                ]),
            ])

            ->recordActionsPosition(RecordActionsPosition::BeforeColumns)

            ->striped()

            ->defaultSort('aktif', 'desc')

            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
