<?php

namespace App\Filament\Resources\UkpTransferObats\Schemas;

use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;

class UkpTransferObatInfolist
{
    public static function configure(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([

                Section::make('TRANSFER OBAT')
                    ->columns(2)
                    ->schema([

                        TextEntry::make('obat.nama')->label('Obat'),
                        TextEntry::make('dariUnit.nama')->label('Dari Unit'),
                        TextEntry::make('keUnit.nama')->label('Ke Unit'),
                        TextEntry::make('jumlah')->label('Jumlah'),
                        TextEntry::make('tanggal')->label('Tanggal')->date('d M Y'),
                        TextEntry::make('status')->label('Status')->badge(),
                        TextEntry::make('keterangan')->label('Keterangan')->columnSpanFull(),

                    ]),

            ]);
    }
}
