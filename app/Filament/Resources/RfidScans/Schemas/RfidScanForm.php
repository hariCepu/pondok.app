<?php

namespace App\Filament\Resources\RfidScans\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class RfidScanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema

            ->components([

                /*
                |--------------------------------------------------------------------------
                | DEVICE CODE
                |--------------------------------------------------------------------------
                */

                TextInput::make('device_code')
                    ->label('Device')
                    ->disabled(),

                /*
                |--------------------------------------------------------------------------
                | UID RFID
                |--------------------------------------------------------------------------
                */

                TextInput::make('uid')
                    ->label('UID RFID')
                    ->disabled(),

                /*
                |--------------------------------------------------------------------------
                | TYPE
                |--------------------------------------------------------------------------
                */

                Select::make('scan_type')
                    ->options([
                        'rfid' => 'RFID',
                        'qrcode' => 'QR Code',
                    ])
                    ->disabled(),

                /*
                |--------------------------------------------------------------------------
                | STATUS
                |--------------------------------------------------------------------------
                */

                Select::make('status')
                    ->options([
                        'masuk' => 'Masuk',
                        'keluar' => 'Keluar',
                    ])
                    ->disabled(),

                /*
                |--------------------------------------------------------------------------
                | IP ADDRESS
                |--------------------------------------------------------------------------
                */

                TextInput::make('ip_address')
                    ->label('IP Device')
                    ->disabled(),

                /*
                |--------------------------------------------------------------------------
                | SCANNED AT
                |--------------------------------------------------------------------------
                */

                DateTimePicker::make('scanned_at')
                    ->disabled(),

            ]);
    }
}
