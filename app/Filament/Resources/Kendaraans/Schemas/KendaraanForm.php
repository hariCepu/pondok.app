<?php

namespace App\Filament\Resources\Kendaraans\Schemas;

use App\Models\Kendaraan;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class KendaraanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('DATA KENDARAAN')
                ->icon('heroicon-o-truck')
                ->collapsible()
                ->schema([

                    Grid::make(2)->schema([

                        TextInput::make('no_plat')
                            ->label('No. Plat / Polisi')
                            ->required()
                            ->maxLength(25),

                        TextInput::make('merk')
                            ->label('Merk / Nama Kendaraan')
                            ->placeholder('cth: Toyota Kijang Innova')
                            ->required()
                            ->maxLength(100),

                        Select::make('jenis_kendaraan')
                            ->label('Jenis Kendaraan')
                            ->options(Kendaraan::jenisLabels())
                            ->required(),

                        TextInput::make('tahun')
                            ->label('Tahun')
                            ->numeric()
                            ->nullable(),

                        TextInput::make('warna')
                            ->label('Warna')
                            ->maxLength(30)
                            ->nullable(),

                        TextInput::make('km_terakhir')
                            ->label('Km. Terakhir (Odometer)')
                            ->numeric()
                            ->suffix('km')
                            ->nullable(),

                        Toggle::make('aktif')
                            ->label('Aktif')
                            ->default(true),

                        Textarea::make('keterangan')
                            ->label('Keterangan')
                            ->rows(2)
                            ->columnSpanFull()
                            ->nullable(),

                    ]),

                ]),

        ]);
    }
}