<?php

namespace App\Filament\Resources\UkpEventKesehatans\Schemas;

use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;

class UkpEventKesehatanInfolist
{
    public static function configure(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([

                Section::make('EVENT KESEHATAN')
                    ->columns(2)
                    ->schema([

                        TextEntry::make('nama_event')->label('Nama Event'),
                        TextEntry::make('kegiatan.nama')->label('Master Kegiatan')->placeholder('-'),
                        TextEntry::make('tanggal_event')->label('Tanggal')->date('d M Y'),
                        TextEntry::make('lokasi_event')->label('Lokasi')->placeholder('-'),
                        TextEntry::make('penanggungJawab.nama')->label('Penanggung Jawab')->placeholder('-'),
                        TextEntry::make('petugas_kesehatan')
                            ->label('Petugas Kesehatan')
                            ->state(fn ($record) => collect($record->petugas_kesehatan ?? [])
                                ->map(fn ($id) => \App\Models\Guru::find($id)?->nama)
                                ->filter()
                                ->implode(', '))
                            ->placeholder('-'),
                        TextEntry::make('catatan')->label('Catatan')->columnSpanFull(),

                    ]),

            ]);
    }
}
