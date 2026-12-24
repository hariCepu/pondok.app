<?php

namespace App\Filament\Resources\BookingKunjungans\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class BookingKunjunganForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('DATA BOOKING')
                ->schema([

                    Grid::make(['default' => 1, 'md' => 2])->schema([

                        TextInput::make('nama_rombongan')
                            ->label('Nama Rombongan')
                            ->required(),

                        TextInput::make('ketua_rombongan')
                            ->label('Ketua Rombongan')
                            ->required(),

                        TextInput::make('nomor_hp_ketua')
                            ->label('Nomor HP Ketua')
                            ->tel()
                            ->maxLength(20),

                        TextInput::make('asal')
                            ->label('Asal')
                            ->placeholder('Asal daerah / instansi'),

                    ]),

                    Grid::make(['default' => 1, 'md' => 3])->schema([

                        TextInput::make('jumlah_laki_dewasa')
                            ->label('Laki-laki Dewasa')
                            ->numeric()
                            ->default(0)
                            ->minValue(0)
                            ->live()
                            ->afterStateUpdated(fn (Set $set, Get $get) => self::hitungTotal($set, $get)
                            ),

                        TextInput::make('jumlah_wanita_dewasa')
                            ->label('Wanita Dewasa')
                            ->numeric()
                            ->default(0)
                            ->minValue(0)
                            ->live()
                            ->afterStateUpdated(fn (Set $set, Get $get) => self::hitungTotal($set, $get)
                            ),

                        TextInput::make('jumlah_anak_anak')
                            ->label('Anak-anak / Balita')
                            ->numeric()
                            ->default(0)
                            ->minValue(0)
                            ->live()
                            ->afterStateUpdated(fn (Set $set, Get $get) => self::hitungTotal($set, $get)
                            ),

                    ]),

                    Grid::make(['default' => 1, 'md' => 2])->schema([

                        TextInput::make('total_tamu')
                            ->label('Total Tamu Rombongan')
                            ->numeric()
                            ->readOnly(),

                    ]),
                ]),
        ]);
    }

    protected static function hitungTotal(Set $set, Get $get): void
    {
        $laki = (int) $get('jumlah_laki_dewasa');
        $wanita = (int) $get('jumlah_wanita_dewasa');
        $anak = (int) $get('jumlah_anak_anak');
        $set('total_tamu', $laki + $wanita + $anak);
    }
}
