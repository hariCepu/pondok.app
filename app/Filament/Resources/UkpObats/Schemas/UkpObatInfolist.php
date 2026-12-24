<?php

namespace App\Filament\Resources\UkpObats\Schemas;

use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;

class UkpObatInfolist
{
    public static function configure(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([

                Section::make('MASTER OBAT')
                    ->columns(2)
                    ->schema([

                        TextEntry::make('kode')->label('Kode'),
                        TextEntry::make('nama')->label('Nama Obat'),
                        TextEntry::make('unit.nama')->label('Unit / Gudang'),
                        TextEntry::make('kategori')->label('Kategori')->placeholder('-'),
                        TextEntry::make('satuan')->label('Satuan')->placeholder('-'),
                        TextEntry::make('stok')->label('Stok'),
                        TextEntry::make('stok_minimum')->label('Stok Minimum'),
                        TextEntry::make('batch')->label('Batch')->placeholder('-'),
                        TextEntry::make('tanggal_kadaluarsa')->label('Kadaluarsa')->date('d M Y')->placeholder('-'),
                        TextEntry::make('keterangan')->label('Keterangan')->columnSpanFull(),

                    ]),

            ]);
    }
}
