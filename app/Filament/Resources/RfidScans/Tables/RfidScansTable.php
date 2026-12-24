<?php

namespace App\Filament\Resources\RfidScans\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables;
use Filament\Tables\Table;

class RfidScansTable
{
    public static function configure(Table $table): Table
    {
        return $table

            ->columns([

                /*
                |--------------------------------------------------------------------------
                | SANTRI
                |--------------------------------------------------------------------------
                */

                Tables\Columns\TextColumn::make('santri.nama')
                    ->label('Santri')
                    ->searchable()
                    ->sortable(),

                /*
                |--------------------------------------------------------------------------
                | DEVICE
                |--------------------------------------------------------------------------
                */

                Tables\Columns\TextColumn::make('device_code')
                    ->label('Device')
                    ->searchable(),

                /*
                |--------------------------------------------------------------------------
                | UID RFID
                |--------------------------------------------------------------------------
                */

                Tables\Columns\TextColumn::make('uid')
                    ->label('UID RFID')
                    ->searchable()
                    ->copyable(),

                /*
                |--------------------------------------------------------------------------
                | TYPE
                |--------------------------------------------------------------------------
                */

                Tables\Columns\BadgeColumn::make('scan_type')
                    ->label('Type')
                    ->colors([
                        'primary' => 'rfid',
                        'success' => 'qrcode',
                    ]),

                /*
                |--------------------------------------------------------------------------
                | STATUS
                |--------------------------------------------------------------------------
                */

                Tables\Columns\BadgeColumn::make('status')
                    ->colors([
                        'success' => 'masuk',
                        'danger' => 'keluar',
                    ]),

                /*
                |--------------------------------------------------------------------------
                | IP ADDRESS
                |--------------------------------------------------------------------------
                */

                Tables\Columns\TextColumn::make('ip_address')
                    ->label('IP Device'),

                /*
                |--------------------------------------------------------------------------
                | SCANNED AT
                |--------------------------------------------------------------------------
                */

                Tables\Columns\TextColumn::make('scanned_at')
                    ->label('Waktu Scan')
                    ->dateTime('d M Y H:i:s')
                    ->sortable(),

            ])

            ->filters([

                //

            ])

            ->recordActions([

                ViewAction::make(),

                EditAction::make(),

            ])

            ->toolbarActions([

                BulkActionGroup::make([

                    DeleteBulkAction::make(),

                ]),

            ]);
    }
}
