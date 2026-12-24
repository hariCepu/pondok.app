<?php

namespace App\Filament\Resources\UkpRujukans\Tables;

use App\Models\UkpRujukan;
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

class UkpRujukansTable
{
    public static function configure(Table $table): Table
    {
        return $table

            ->columns([

                TextColumn::make('no')
                    ->label('NO')
                    ->state(fn ($record, $rowLoop) => $rowLoop->iteration)
                    ->alignment(Alignment::Center),

                TextColumn::make('pasienKesehatan.nama_lengkap')
                    ->label('NAMA PASIEN')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('unit.nama')
                    ->label('UNIT UKP')
                    ->sortable(),

                TextColumn::make('nama_rumah_sakit')
                    ->label('RUMAH SAKIT')
                    ->searchable(),

                TextColumn::make('tanggal')
                    ->label('TANGGAL')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('status')
                    ->label('STATUS')
                    ->badge()
                    ->formatStateUsing(fn ($state) => UkpRujukan::statusLabels()[$state] ?? $state)
                    ->color(fn (string $state): string => match ($state) {
                        'selesai' => 'success',
                        'dirujuk' => 'info',
                        'ditangani_rs' => 'warning',
                        'kembali' => 'primary',
                        default => 'gray',
                    }),

            ])

            ->filters([

                SelectFilter::make('unit_ukp_id')
                    ->label('Unit UKP')
                    ->relationship('unit', 'nama'),

                SelectFilter::make('status')
                    ->options(UkpRujukan::statusLabels()),

            ])

            ->recordActions([
                ActionGroup::make([
                    ViewAction::make(),
                    EditAction::make(),
                ]),
            ])

            ->recordActionsPosition(RecordActionsPosition::BeforeColumns)

            ->striped()

            ->defaultSort('created_at', 'desc')

            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}