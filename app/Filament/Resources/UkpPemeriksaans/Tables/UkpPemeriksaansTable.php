<?php

namespace App\Filament\Resources\UkpPemeriksaans\Tables;

use App\Models\UkpPemeriksaan;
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

class UkpPemeriksaansTable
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
                    ->label('PASIEN')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('unit.nama')
                    ->label('UNIT'),

                TextColumn::make('tanggal')
                    ->label('TANGGAL')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('petugas.nama')
                    ->label('PETUGAS'),

                TextColumn::make('diagnosis')
                    ->label('DIAGNOSIS')
                    ->limit(30)
                    ->searchable(),

                TextColumn::make('keputusan')
                    ->label('KEPUTUSAN')
                    ->badge()
                    ->formatStateUsing(fn ($state) => UkpPemeriksaan::keputusanLabels()[$state] ?? $state)
                    ->color(fn ($state) => match ($state) {
                        'rawat_inap' => 'warning',
                        'rujuk' => 'danger',
                        'rawat_jalan' => 'info',
                        default => 'success',
                    }),

            ])

            ->filters([

                SelectFilter::make('unit_ukp_id')
                    ->label('Unit UKP')
                    ->relationship('unit', 'nama'),

                SelectFilter::make('keputusan')
                    ->label('Keputusan')
                    ->options(UkpPemeriksaan::keputusanLabels()),

                \Filament\Tables\Filters\Filter::make('hari_ini')
                    ->label('Hari Ini')
                    ->query(fn ($query) => $query->whereDate('tanggal', today())),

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
