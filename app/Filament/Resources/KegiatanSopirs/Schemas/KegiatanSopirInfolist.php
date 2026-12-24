<?php

namespace App\Filament\Resources\KegiatanSopirs\Schemas;

use App\Models\KegiatanSopir;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class KegiatanSopirInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('KEGIATAN SOPIR')
                ->columns(2)
                ->schema([

                    TextEntry::make('tanggal')
                        ->label('Tanggal')
                        ->date('d M Y')
                        ->badge(),

                    TextEntry::make('kendaraan')
                        ->label('Kendaraan')
                        ->state(fn ($record) => $record->kendaraan
                            ? $record->kendaraan->no_plat.' — '.$record->kendaraan->merk
                            : '-'),

                    TextEntry::make('jenis_kegiatan')
                        ->label('Jenis Kegiatan')
                        ->formatStateUsing(fn (?string $state) => $state ? (KegiatanSopir::jenisKegiatanLabels()[$state] ?? $state) : '-')
                        ->badge()
                        ->color('info'),

                    TextEntry::make('sopir')
                        ->label('Sopir')
                        ->state(fn ($record) => $record->sopir?->nama ?? '-')
                        ->placeholder('-'),

                    TextEntry::make('tujuan')
                        ->label('Tujuan')
                        ->columnSpanFull(),

                    TextEntry::make('penumpang')
                        ->label('Penumpang')
                        ->columnSpanFull()
                        ->placeholder('-'),

                    TextEntry::make('jam_berangkat')
                        ->label('Jam Berangkat')
                        ->time('H:i')
                        ->placeholder('-'),

                    TextEntry::make('jam_pulang')
                        ->label('Jam Pulang')
                        ->time('H:i')
                        ->placeholder('-'),

                    TextEntry::make('jarak_tempuh')
                        ->label('Jarak Tempuh')
                        ->suffix(' km')
                        ->placeholder('-'),

                    TextEntry::make('keterangan')
                        ->label('Keterangan')
                        ->columnSpanFull()
                        ->placeholder('-'),

                    ImageEntry::make('foto_kegiatan')
                        ->label('Foto Kegiatan')
                        ->disk('public')
                        ->extraImgAttributes(['class' => 'rounded-lg object-cover'])
                        ->height(240)
                        ->columnSpanFull(),

                ]),

        ]);
    }
}