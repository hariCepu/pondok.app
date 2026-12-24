<?php

namespace App\Filament\Resources\UkpMonitoringInaps\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UkpMonitoringInapInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('MONITORING RAWAT INAP')
                ->schema([

                    TextEntry::make('rawatInap.pasienKesehatan.nama_lengkap')
                        ->label('Pasien Rawat Inap'),

                    TextEntry::make('tanggal')
                        ->label('Tanggal')
                        ->date('d M Y'),

                    TextEntry::make('jam')
                        ->label('Jam'),

                    TextEntry::make('petugas.nama')
                        ->label('Petugas'),

                    TextEntry::make('suhu')
                        ->label('Suhu'),

                    TextEntry::make('tekanan_darah')
                        ->label('Tekanan Darah'),

                    TextEntry::make('denyut_nadi')
                        ->label('Denyut Nadi'),

                    TextEntry::make('saturasi_oksigen')
                        ->label('Saturasi Oksigen'),

                    TextEntry::make('kondisi')
                        ->label('Kondisi'),

                    TextEntry::make('tindakan')
                        ->label('Tindakan'),

                    TextEntry::make('obat')
                        ->label('Obat'),

                    TextEntry::make('catatan')
                        ->label('Catatan'),

                ])->columns(2),

        ]);
    }
}