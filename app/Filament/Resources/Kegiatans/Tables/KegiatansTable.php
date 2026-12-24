<?php

namespace App\Filament\Resources\Kegiatans\Tables;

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

class KegiatansTable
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
                    ->label('NAMA KEGIATAN')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('kategoriKegiatan.nama')
                    ->label('KATEGORI')
                    ->badge()
                    ->color('info'),

                TextColumn::make('jenis')
                    ->label('JENIS')
                    ->formatStateUsing(fn ($state) => ucfirst($state ?? '-'))
                    ->badge(),

                TextColumn::make('lokasi')
                    ->label('LOKASI')
                    ->searchable()
                    ->toggleable(),

                IconColumn::make('wajib')
                    ->label('WAJIB')
                    ->boolean()
                    ->alignment(Alignment::Center)
                    ->trueColor('warning')
                    ->falseColor('gray'),

                IconColumn::make('aktif')
                    ->label('AKTIF')
                    ->boolean()
                    ->alignment(Alignment::Center),

            ])

            ->filters([
                SelectFilter::make('kategori_kegiatan_id')
                    ->label('Kategori')
                    ->relationship('kategoriKegiatan', 'nama')
                    ->searchable()
                    ->preload(),

                TernaryFilter::make('wajib')
                    ->label('Wajib'),

                TernaryFilter::make('aktif')
                    ->label('Aktif'),
            ])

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
