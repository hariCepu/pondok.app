<?php

namespace App\Filament\Resources\Devices\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class DeviceInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('DEVICE RFID')
                    ->description('Informasi Konfigurasi RFID Device WiFi')
                    ->schema([
                        Grid::make([
                            'default' => 1,
                            'md' => 2,
                            'xl' => 3,
                        ])
                            ->schema([
                                TextEntry::make('device_code')
                                    ->label('Kode Device')
                                    ->copyable()
                                    ->badge()
                                    ->color('primary'),
                                TextEntry::make('name')
                                    ->label('Nama Device'),
                                TextEntry::make('location')
                                    ->label('Lokasi Device'),
                                TextEntry::make('ip_address')
                                    ->label('IP Address')
                                    ->copyable()
                                    ->badge()
                                    ->color('gray'),
                                TextEntry::make('server_url')
                                    ->label('Server URL')
                                    ->copyable()
                                    ->default('-'),
                                TextEntry::make('mac_address')
                                    ->label('MAC Address')
                                    ->copyable()
                                    ->default('-'),
                                TextEntry::make('serial_number')
                                    ->label('Serial Number')
                                    ->copyable()
                                    ->default('-'),
                                IconEntry::make('is_active')
                                    ->label('Device Aktif')
                                    ->boolean(),
                                IconEntry::make('online')
                                    ->label('Online')
                                    ->state(function ($record) {
                                        return $record->isOnline();
                                    })
                                    ->boolean(),
                                TextEntry::make('last_seen_at')
                                    ->label('Terakhir Online')
                                    ->since(),
                            ]),
                        TextEntry::make('description')
                            ->label('Keterangan')
                            ->default('-')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
