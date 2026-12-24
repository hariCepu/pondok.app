<?php

namespace App\Filament\Resources\UkpJenisPasiens\Schemas;

use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;

class UkpJenisPasienInfolist
{
    public static function configure(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([

                Section::make('DATA JENIS PASIEN')
                    ->columns(2)
                    ->schema([

                        TextEntry::make('kode')->label('Kode')->badge(),
                        TextEntry::make('nama')->label('Nama Jenis Pasien'),
                        TextEntry::make('urutan')->label('Urutan'),
                        TextEntry::make('aktif')
                            ->label('Status')
                            ->state(fn ($record) => $record->aktif ? 'Aktif' : 'Nonaktif')
                            ->badge()
                            ->color(fn ($state) => $state === 'Aktif' ? 'success' : 'gray'),
                        TextEntry::make('keterangan')->label('Keterangan')->columnSpanFull()->placeholder('-'),
                        TextEntry::make('created_at')->label('Dibuat')->dateTime('d M Y H:i:s'),
                        TextEntry::make('updated_at')->label('Diperbarui')->dateTime('d M Y H:i:s'),

                    ]),

            ]);
    }
}