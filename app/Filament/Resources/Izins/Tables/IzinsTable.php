<?php

namespace App\Filament\Resources\Izins\Tables;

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
use Illuminate\Support\Str;

class IzinsTable
{
    public static function configure(Table $table): Table
    {
        return $table

            ->columns([

                TextColumn::make('no')
                    ->label('NO')
                    ->state(fn ($record, $rowLoop) => $rowLoop->iteration)
                    ->alignment(Alignment::Center),

                TextColumn::make('santri.nama')
                    ->label('SANTRI')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('jenis')
                    ->label('JENIS')
                    ->searchable(),

                TextColumn::make('tanggal_mulai')
                    ->label('MULAI')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('tanggal_selesai')
                    ->label('SELESAI')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('status')
                    ->label('STATUS')
                    ->badge()
                    ->formatStateUsing(fn ($state) => Str::title(str_replace('_', ' ', $state)))
                    ->color(fn (string $state): string => match ($state) {
                        'disetujui' => 'success',
                        'ditolak' => 'danger',
                        'selesai' => 'info',
                        default => 'warning',
                    }),

                TextColumn::make('user.name')
                    ->label('DIAJUKAN')
                    ->searchable(),

                TextColumn::make('created_at')
                    ->label('DIBUAT')
                    ->dateTime('d M Y H:i')
                    ->sortable(),

            ])

            ->filters([

                SelectFilter::make('status')
                    ->options([
                        'menunggu' => 'Menunggu',
                        'disetujui' => 'Disetujui',
                        'ditolak' => 'Ditolak',
                        'selesai' => 'Selesai',
                    ]),

                SelectFilter::make('santri_id')
                    ->label('Santri')
                    ->relationship('santri', 'nama')
                    ->searchable()
                    ->preload(),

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
