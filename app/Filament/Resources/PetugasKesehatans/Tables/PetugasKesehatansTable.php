<?php

namespace App\Filament\Resources\PetugasKesehatans\Tables;

use App\Filament\Resources\Gurus\GuruResource;
use Filament\Actions\ActionGroup;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Enums\Alignment;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\RecordActionsPosition;
use Filament\Tables\Table;

class PetugasKesehatansTable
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
                    ->label('NAMA')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('jenis_kelamin')
                    ->label('JK')
                    ->badge()
                    ->color(fn ($state) => $state === 'Perempuan' ? 'danger' : 'info'),

                TextColumn::make('jabatan')
                    ->label('JABATAN')
                    ->searchable()
                    ->badge(),

                TextColumn::make('posisis.nama')
                    ->label('POSISI')
                    ->badge()
                    ->color('info')
                    ->placeholder('-'),

                TextColumn::make('telepon')
                    ->label('TELEPON')
                    ->searchable(),

                IconColumn::make('aktif')
                    ->label('AKTIF')
                    ->boolean()
                    ->alignment(Alignment::Center),

            ])

            ->filters([])

            ->recordActions([
                ActionGroup::make([
                    ViewAction::make()
                        ->url(fn ($record) => GuruResource::getUrl('view', ['record' => $record])),
                    EditAction::make()
                        ->url(fn ($record) => GuruResource::getUrl('edit', ['record' => $record])),
                ]),
            ])

            ->recordActionsPosition(RecordActionsPosition::BeforeColumns)

            ->striped()

            ->defaultSort('nama');
    }
}