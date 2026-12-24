<?php

namespace App\Filament\Resources\Devices\Schemas;

use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class DeviceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('DEVICE RFID')
                    ->description('Konfigurasi RFID Device WiFi')
                    ->schema([

                        Grid::make([
                            'default' => 1,
                            'md' => 2,
                            'xl' => 3,
                        ])
                            ->schema([

                                TextInput::make('device_code')
                                    ->label('Kode Device')
                                    ->required()
                                    ->unique(ignoreRecord: true)
                                    ->maxLength(50)
                                    ->helperText('Contoh: RFID-GATE-01'),

                                TextInput::make('name')
                                    ->label('Nama Device')
                                    ->required()
                                    ->maxLength(100)
                                    ->helperText('Contoh: Gerbang Utama'),

                                TextInput::make('location')
                                    ->label('Lokasi Device')
                                    ->maxLength(255)
                                    ->helperText('Contoh: Pintu Asrama Putra'),

                                TextInput::make('ip_address')
                                    ->label('IP Address')
                                    ->required()
                                    ->maxLength(50)
                                    ->placeholder('192.168.101.15')
                                    ->helperText('IP RFID Device di jaringan WiFi'),

                                TextInput::make('server_url')
                                    ->label('Server URL Laravel')
                                    ->required()
                                    ->placeholder('http://192.168.101.10:8000/api/rfid')
                                    ->helperText('URL tujuan device mengirim scan RFID'),

                                TextInput::make('mac_address')
                                    ->label('MAC Address')
                                    ->maxLength(100)
                                    ->placeholder('AA:BB:CC:DD:EE:FF'),

                                TextInput::make('serial_number')
                                    ->label('Serial Number')
                                    ->maxLength(100)
                                    ->helperText('Contoh: SN-2024-001')
                                    ->placeholder('SN-2024-001'),

                                Toggle::make('is_active')
                                    ->label('Device Aktif')
                                    ->default(true),

                                Placeholder::make('info')
                                    ->label('Info')
                                    ->content(function ($record) {

                                        if (! $record) {
                                            return 'Device belum tersimpan';
                                        }

                                        return $record->isOnline()
                                            ? '🟢 Device Online'
                                            : '🔴 Device Offline';
                                    }),

                            ]),

                        Textarea::make('description')
                            ->label('Keterangan')
                            ->rows(3)
                            ->columnSpanFull(),

                    ]),

            ]);
    }
}
