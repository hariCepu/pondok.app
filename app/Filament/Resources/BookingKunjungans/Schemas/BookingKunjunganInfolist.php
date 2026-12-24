<?php

namespace App\Filament\Resources\BookingKunjungans\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class BookingKunjunganInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('DATA BOOKING')
                ->schema([

                    Grid::make(['default' => 1, 'md' => 2])->schema([

                        TextEntry::make('nama_rombongan')
                            ->label('Nama Rombongan'),

                        TextEntry::make('ketua_rombongan')
                            ->label('Ketua Rombongan'),

                        TextEntry::make('nomor_hp_ketua')
                            ->label('Nomor HP Ketua'),

                        TextEntry::make('asal')
                            ->label('Asal'),

                    ]),

                    Grid::make(['default' => 1, 'md' => 3])->schema([

                        TextEntry::make('jumlah_laki_dewasa')
                            ->label('Laki-laki Dewasa'),

                        TextEntry::make('jumlah_wanita_dewasa')
                            ->label('Wanita Dewasa'),

                        TextEntry::make('jumlah_anak_anak')
                            ->label('Anak-anak / Balita'),

                    ]),

                    Grid::make(['default' => 1, 'md' => 2])->schema([

                        TextEntry::make('total_tamu')
                            ->label('Total Tamu Rombongan'),

                    ]),
                ]),
        ]);
    }
}
