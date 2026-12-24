<?php

namespace App\Filament\Resources\JenisPerbaikans\Schemas;

use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;

class JenisPerbaikanInfolist
{
    public static function configure(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([

                Section::make('DATA JENIS PERBAIKAN')
                    ->columns(2)
                    ->schema([

                        TextEntry::make('kode')->label('Kode')->badge(),
                        TextEntry::make('nama')->label('Nama Jenis Perbaikan'),
                        TextEntry::make('urutan')->label('Urutan'),
                        TextEntry::make('aktif')
                            ->label('Status')
                            ->state(fn ($record) => $record->aktif ? 'Aktif' : 'Nonaktif')
                            ->badge()
                            ->color(fn ($state) => $state === 'Aktif' ? 'success' : 'gray'),
                        TextEntry::make('keterangan')->label('Keterangan')->columnSpanFull()->placeholder('-'),

                    ]),

            ]);
    }
}