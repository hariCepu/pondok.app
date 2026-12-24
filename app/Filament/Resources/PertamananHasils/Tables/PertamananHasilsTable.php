<?php

namespace App\Filament\Resources\PertamananHasils\Tables;

use App\Models\PertamananHasil;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Enums\Alignment;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\Summarizers\Sum;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\RecordActionsPosition;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PertamananHasilsTable
{
    public static function configure(Table $table): Table
    {
        return $table

            ->columns([

                TextColumn::make('no')
                    ->label('NO')
                    ->state(fn ($record, $rowLoop) => $rowLoop->iteration)
                    ->alignment(Alignment::Center),

                TextColumn::make('tanggal')
                    ->label('TANGGAL')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('kategori')
                    ->label('KATEGORI')
                    ->formatStateUsing(fn (?string $state) => $state ? (PertamananHasil::kategoriLabels()[$state] ?? $state) : '-')
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        PertamananHasil::KATEGORI_PERKEBUNAN => 'success',
                        PertamananHasil::KATEGORI_PETERNAKAN => 'warning',
                        PertamananHasil::KATEGORI_PERIKANAN => 'info',
                        default => 'gray',
                    })
                    ->sortable(),

                TextColumn::make('nama_hasil')
                    ->label('NAMA HASIL')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('lokasi.nama')
                    ->label('LOKASI')
                    ->placeholder('-'),

                TextColumn::make('jumlah')
                    ->label('JUMLAH')
                    ->suffix(fn ($record) => $record->satuan ? ' '.$record->satuan : '')
                    ->sortable()
                    ->placeholder('-'),

                TextColumn::make('total')
                    ->label('TOTAL')
                    ->money('IDR')
                    ->sortable()
                    ->summarize(
                        Sum::make('total-nilai')
                            ->label('TOTAL NILAI')
                            ->money('IDR')
                    ),

                ImageColumn::make('dokumentasi')
                    ->label('FOTO')
                    ->disk('public')
                    ->circular()
                    ->height(40)
                    ->placeholder('-'),

            ])

            ->filters([

                SelectFilter::make('kategori')
                    ->label('Kategori')
                    ->options(PertamananHasil::kategoriLabels()),

                SelectFilter::make('lokasi_id')
                    ->label('Lokasi')
                    ->relationship('lokasi', 'nama'),

            ])

            ->recordActions([
                ActionGroup::make([
                    ViewAction::make(),
                    EditAction::make(),
                ]),
            ])

            ->recordActionsPosition(RecordActionsPosition::BeforeColumns)

            ->striped()

            ->defaultSort('tanggal', 'desc')

            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
