<?php

namespace App\Filament\Resources\UkpRawatInaps\Tables;

use App\Models\UkpRawatInap;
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

class UkpRawatInapsTable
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

                TextColumn::make('bed.nama_bed')
                    ->label('BED')
                    ->placeholder('-'),

                TextColumn::make('tanggal_masuk')
                    ->label('MASUK')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('diagnosis')
                    ->label('DIAGNOSIS')
                    ->limit(25)
                    ->searchable(),

                TextColumn::make('status')
                    ->label('STATUS')
                    ->badge()
                    ->formatStateUsing(fn ($state) => UkpRawatInap::statusLabels()[$state] ?? $state)
                    ->color(fn ($state) => match ($state) {
                        'dirawat' => 'warning',
                        'observasi' => 'info',
                        'menunggu_rujukan' => 'danger',
                        'pulang' => 'success',
                        'dirujuk' => 'gray',
                        default => 'gray',
                    }),

            ])

            ->filters([

                SelectFilter::make('unit_ukp_id')
                    ->label('Unit UKP')
                    ->relationship('unit', 'nama'),

                SelectFilter::make('status')
                    ->label('Status')
                    ->options(UkpRawatInap::statusLabels()),

                \Filament\Tables\Filters\Filter::make('aktif')
                    ->label('Masih Dirawat')
                    ->query(fn ($query) => $query->whereIn('status', ['dirawat', 'observasi', 'menunggu_rujukan'])),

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
