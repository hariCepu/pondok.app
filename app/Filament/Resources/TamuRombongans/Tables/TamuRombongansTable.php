<?php

namespace App\Filament\Resources\TamuRombongans\Tables;

use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\RecordActionsPosition;
use Filament\Tables\Table;

class TamuRombongansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                ImageColumn::make('foto')
                    ->label('FOTO')
                    ->disk('public')
                    ->square()
                    ->placeholder('Belum ada')
                    ->toggleable(),

                TextColumn::make('nama_rombongan')
                    ->label('NAMA ROMBONGAN')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('ketua_rombongan')
                    ->label('KETUA')
                    ->searchable(),

                TextColumn::make('asal')
                    ->label('ASAL')
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('jumlah_tamu')
                    ->label('JUMLAH')
                    ->sortable(),

                TextColumn::make('jumlah_laki_dewasa')
                    ->label('LK DW')
                    ->toggleable(),

                TextColumn::make('jumlah_wanita_dewasa')
                    ->label('WN DW')
                    ->toggleable(),

                TextColumn::make('jumlah_anak_anak')
                    ->label('ANAK')
                    ->toggleable(),

                IconColumn::make('status_menginap')
                    ->label('INAP')
                    ->boolean(),

                TextColumn::make('jumlah_bus')
                    ->label('BUS'),

                TextColumn::make('jumlah_mobil')
                    ->label('MOBIL'),

                TextColumn::make('status_kunjungan')
                    ->label('STATUS')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Menunggu' => 'warning',
                        'Masuk' => 'info',
                        'Selesai' => 'success',
                    }),

                TextColumn::make('created_at')
                    ->label('TGL INPUT')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(),

            ])

            ->filters([])

            ->recordActions([
                ActionGroup::make(
                    [
                        ViewAction::make(),
                        EditAction::make(),
                    ]
                ),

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
