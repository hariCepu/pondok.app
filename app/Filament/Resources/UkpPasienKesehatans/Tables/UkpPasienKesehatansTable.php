<?php

namespace App\Filament\Resources\UkpPasienKesehatans\Tables;

use App\Models\UkpPasienKesehatan;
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

class UkpPasienKesehatansTable
{
    public static function configure(Table $table): Table
    {
        return $table

            ->columns([

                TextColumn::make('no')
                    ->label('NO')
                    ->state(fn ($record, $rowLoop) => $rowLoop->iteration)
                    ->alignment(Alignment::Center),

                TextColumn::make('nama_lengkap')
                    ->label('NAMA')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('unit.nama')
                    ->label('UNIT UKP')
                    ->sortable(),

                TextColumn::make('pasien_type')
                    ->label('JENIS PASIEN')
                    ->badge()
                    ->formatStateUsing(fn ($state) => UkpPasienKesehatan::pasienTypeLabels()[$state] ?? $state),

                TextColumn::make('jenis_kelamin')
                    ->label('JK')
                    ->badge()
                    ->color(fn ($state) => $state === 'Perempuan' ? 'danger' : 'info'),

                TextColumn::make('status')
                    ->label('STATUS')
                    ->badge()
                    ->color(fn ($state) => $state === 'aktif' ? 'success' : 'gray'),

            ])

            ->filters([

                SelectFilter::make('unit_ukp_id')
                    ->label('Unit UKP')
                    ->relationship('unit', 'nama'),

                SelectFilter::make('pasien_type')
                    ->label('Jenis Pasien')
                    ->options(UkpPasienKesehatan::pasienTypeLabels()),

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
