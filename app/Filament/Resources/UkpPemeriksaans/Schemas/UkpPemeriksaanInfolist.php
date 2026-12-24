<?php

namespace App\Filament\Resources\UkpPemeriksaans\Schemas;

use App\Models\UkpPemeriksaan;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;

class UkpPemeriksaanInfolist
{
    public static function configure(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([

                Section::make('PEMERIKSAAN')
                    ->columns(2)
                    ->schema([

                        TextEntry::make('pasienKesehatan.nama_lengkap')->label('Pasien'),
                        TextEntry::make('unit.nama')->label('Unit UKP'),
                        TextEntry::make('tanggal')->label('Tanggal')->date('d M Y'),
                        TextEntry::make('petugas.nama')->label('Petugas')->placeholder('-'),
                        TextEntry::make('keluhan')->label('Keluhan')->columnSpanFull(),
                        TextEntry::make('suhu')->label('Suhu (°C)')->placeholder('-'),
                        TextEntry::make('tekanan_darah')->label('Tekanan Darah')->placeholder('-'),
                        TextEntry::make('denyut_nadi')->label('Denyut Nadi')->placeholder('-'),
                        TextEntry::make('saturasi_oksigen')->label('Saturasi O2')->placeholder('-'),
                        TextEntry::make('diagnosis')->label('Diagnosis')->columnSpanFull(),
                        TextEntry::make('tindakan')->label('Tindakan')->columnSpanFull(),
                        TextEntry::make('catatan')->label('Catatan')->columnSpanFull(),
                        TextEntry::make('keputusan')
                            ->label('Keputusan')
                            ->state(fn ($record) => UkpPemeriksaan::keputusanLabels()[$record->keputusan] ?? $record->keputusan)
                            ->badge(),

                    ]),

            ]);
    }
}
