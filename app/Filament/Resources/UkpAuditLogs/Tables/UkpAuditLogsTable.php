<?php

namespace App\Filament\Resources\UkpAuditLogs\Tables;

use Filament\Actions\ViewAction;
use Filament\Support\Enums\Alignment;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class UkpAuditLogsTable
{
    public static function configure(Table $table): Table
    {
        return $table

            ->columns([

                TextColumn::make('no')
                    ->label('NO')
                    ->state(fn ($record, $rowLoop) => $rowLoop->iteration)
                    ->alignment(Alignment::Center),

                TextColumn::make('module')
                    ->label('MODUL')
                    ->searchable(),

                TextColumn::make('action')
                    ->label('AKSI')
                    ->searchable(),

                TextColumn::make('record_id')
                    ->label('ID REKAM'),

                TextColumn::make('user.name')
                    ->label('USER')
                    ->searchable(),

                TextColumn::make('created_at')
                    ->label('WAKTU')
                    ->dateTime('d M Y H:i')
                    ->sortable(),

            ])

            ->recordActions([
                ViewAction::make(),
            ])

            ->striped()

            ->defaultSort('created_at', 'desc');
    }
}