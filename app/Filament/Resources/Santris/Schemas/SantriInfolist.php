<?php

namespace App\Filament\Resources\Santris\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SantriInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('DATA SANTRI')
                ->schema([

                    TextEntry::make('nama')
                        ->label('Nama'),

                    TextEntry::make('nis')
                        ->label('NIS'),

                    TextEntry::make('tipe_boarding_label')
                        ->label('Tipe / Sistem Boarding')
                        ->badge()
                        ->color('primary')
                        ->placeholder('-'),

                    TextEntry::make('status.nama')
                        ->label('Status'),

                    TextEntry::make('pelajar.nama')
                        ->label('Pendidikan'),

TextEntry::make('kamarSantri.nama_kamar')
                        ->label('Kamar / Kelompok'),

TextEntry::make('klasifikasiSantri.nama')
                        ->label('Klasifikasi Pembelajaran')
                        ->badge()
                        ->color('warning')
                        ->placeholder('-'),

TextEntry::make('tanggal_lahir')
                        ->label('Tanggal Lahir')
                        ->date('d M Y')
                        ->placeholder('-'),

                    TextEntry::make('asal')
                        ->label('Asal'),

                    TextEntry::make('wali')
                        ->label('Wali'),

                    TextEntry::make('nomor_hp')
                        ->label('Nomor HP'),

                ])->columns(2),

        ]);
    }
}
