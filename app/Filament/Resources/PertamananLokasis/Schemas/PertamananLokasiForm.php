<?php

namespace App\Filament\Resources\PertamananLokasis\Schemas;

use App\Models\PertamananLokasi;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PertamananLokasiForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('DATA LOKASI PERTAMANAN')
                ->icon('heroicon-o-home-modern')
                ->collapsible()
                ->schema([

                    Grid::make(2)->schema([

                        TextInput::make('nama')
                            ->label('Nama Lokasi / Lokal')
                            ->placeholder('cth: Green House A, Lahan Kebun Utara...')
                            ->required()
                            ->maxLength(100),

                        Select::make('jenis_lokasi')
                            ->label('Jenis Lokasi')
                            ->options(PertamananLokasi::jenisLokasiLabels())
                            ->default(PertamananLokasi::JENIS_GREEN_HOUSE)
                            ->required(),

                        TextInput::make('luas')
                            ->label('Luas')
                            ->placeholder('cth: 10 m x 6 m / 100 m²')
                            ->maxLength(50)
                            ->nullable(),

                        Toggle::make('aktif')
                            ->label('Aktif')
                            ->default(true),

                        Textarea::make('lokasi_detail')
                            ->label('Detail Lokasi')
                            ->rows(2)
                            ->columnSpanFull()
                            ->nullable(),

                    ]),

                ]),

        ]);
    }
}
