<?php

namespace App\Filament\Resources\UkpPasienKesehatans\Schemas;

use Filament\Infolists\Components\Grid;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;

class UkpPasienKesehatanInfolist
{
    public static function configure(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([

                Section::make('DATA PASIEN')
                    ->columns(2)
                    ->schema([

                        TextEntry::make('nama_lengkap')->label('Nama'),
                        TextEntry::make('pasien_type')
                            ->label('Jenis Pasien')
                            ->state(fn ($record) => \App\Models\UkpPasienKesehatan::pasienTypeLabels()[$record->pasien_type] ?? $record->pasien_type),
                        TextEntry::make('jenis_kelamin')->label('Jenis Kelamin'),
                        TextEntry::make('unit.nama')->label('Unit UKP'),
                        TextEntry::make('santri.nama')->label('Santri')->placeholder('-'),
                        TextEntry::make('guru.nama')->label('Pengurus / Pegawai / Guru')->placeholder('-'),
                        TextEntry::make('tamu.nama_tamu')->label('Tamu')->placeholder('-'),
                        TextEntry::make('catatan')->label('Catatan')->columnSpanFull(),

                    ]),

            ]);
    }
}
