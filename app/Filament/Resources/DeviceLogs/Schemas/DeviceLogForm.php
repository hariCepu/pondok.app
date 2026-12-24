<?php

namespace App\Filament\Resources\DeviceLogs\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class DeviceLogForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('DEVICE LOG')
                    ->description('Log scan RFID device')
                    ->schema([

                        Grid::make([
                            'default' => 1,
                            'md' => 2,
                            'xl' => 3,
                        ])
                            ->schema([

                                TextInput::make('device_code')
                                    ->label('Kode Device')
                                    ->disabled(),

                                TextInput::make('device_name')
                                    ->label('Nama Device')
                                    ->disabled(),

                                TextInput::make('ip_address')
                                    ->label('IP Address')
                                    ->disabled(),

                                TextInput::make('rfid')
                                    ->label('RFID Card')
                                    ->disabled(),

                                TextInput::make('santri.nama')
                                    ->label('Nama Santri')
                                    ->disabled(),

                                TextInput::make('santri.nis')
                                    ->label('NIS')
                                    ->disabled(),

                                TextInput::make('scan_type')
                                    ->label('Jenis Scan')
                                    ->disabled(),

                                Toggle::make('is_valid')
                                    ->label('Valid')
                                    ->disabled(),

                                TextInput::make('created_at')
                                    ->label('Waktu Scan')
                                    ->disabled(),

                            ]),

                        Textarea::make('description')
                            ->label('Keterangan')
                            ->rows(3)
                            ->disabled()
                            ->columnSpanFull(),

                    ]),

            ]);
    }
}
