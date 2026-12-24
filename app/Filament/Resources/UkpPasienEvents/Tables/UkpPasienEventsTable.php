<?php

namespace App\Filament\Resources\UkpPasienEvents\Tables;

use App\Models\UkpPasienEvent;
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

class UkpPasienEventsTable
{
    public static function configure(Table $table): Table
    {
        return $table

            ->columns([

                TextColumn::make('no')
                    ->label('NO')
                    ->state(fn ($record, $rowLoop) => $rowLoop->iteration)
                    ->alignment(Alignment::Center),

                TextColumn::make('eventKesehatan.nama_event')
                    ->label('EVENT')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('nama_peserta')
                    ->label('NAMA PESERTA'),

                TextColumn::make('status_akhir')
                    ->label('STATUS AKHIR')
                    ->badge()
                    ->formatStateUsing(fn ($state) => UkpPasienEvent::statusAkhirLabels()[$state] ?? $state)
                    ->color(fn (string $state): string => match ($state) {
                        'selesai_lokasi' => 'success',
                        'dibawa_ukp' => 'warning',
                        'dirujuk_rs' => 'danger',
                        default => 'gray',
                    }),

                TextColumn::make('waktu_kejadian')
                    ->label('WAKTU KEJADIAN')
                    ->dateTime('d M Y H:i')
                    ->sortable(),

            ])

            ->filters([

                SelectFilter::make('event_kesehatan_id')
                    ->label('Event Kesehatan')
                    ->relationship('eventKesehatan', 'nama_event')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('status_akhir')
                    ->label('Status Akhir')
                    ->options(UkpPasienEvent::statusAkhirLabels()),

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