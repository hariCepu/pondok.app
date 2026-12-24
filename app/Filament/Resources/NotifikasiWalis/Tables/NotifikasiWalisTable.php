<?php

namespace App\Filament\Resources\NotifikasiWalis\Tables;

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

class NotifikasiWalisTable
{
    public static function configure(Table $table): Table
    {
        return $table

            ->columns([

                TextColumn::make('no')
                    ->label('NO')
                    ->state(fn ($record, $rowLoop) => $rowLoop->iteration)
                    ->alignment(Alignment::Center),

                TextColumn::make('user.name')
                    ->label('WALI PENERIMA')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('santri.nama')
                    ->label('SANTRI')
                    ->searchable(),

                TextColumn::make('tipe')
                    ->label('JENIS')
                    ->badge(),

                TextColumn::make('judul')
                    ->label('JUDUL')
                    ->limit(40)
                    ->searchable(),

                TextColumn::make('dibaca')
                    ->label('DIBACA')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state ? 'Ya' : 'Belum')
                    ->color(fn ($state) => $state ? 'success' : 'gray')
                    ->alignCenter(),

                TextColumn::make('created_at')
                    ->label('DIBUAT')
                    ->dateTime('d M Y H:i')
                    ->sortable(),

            ])

            ->filters([

                SelectFilter::make('tipe')
                    ->options([
                        'informasi' => 'Informasi',
                        'kehadiran' => 'Kehadiran',
                        'izin' => 'Izin',
                        'pelanggaran' => 'Pelanggaran',
                        'pembinaan' => 'Pembinaan',
                        'pengumuman' => 'Pengumuman',
                    ]),

                SelectFilter::make('dibaca')
                    ->options([
                        '0' => 'Belum dibaca',
                        '1' => 'Sudah dibaca',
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

            ->defaultSort('created_at', 'desc')

            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
