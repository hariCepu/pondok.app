<?php

namespace App\Filament\Resources\PertamananKegiatans\Schemas;

use App\Models\PertamananKegiatan;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PertamananKegiatanInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('KEGIATAN PERTAMANAN')
                ->columns(2)
                ->schema([

                    TextEntry::make('tanggal')
                        ->label('Tanggal')
                        ->date('d M Y')
                        ->badge(),

                    TextEntry::make('lokasi')
                        ->label('Lokasi')
                        ->state(fn ($record) => $record->lokasi?->nama ?? '-'),

                    TextEntry::make('jenis_kegiatan')
                        ->label('Jenis Kegiatan')
                        ->formatStateUsing(fn (?string $state) => $state ? (PertamananKegiatan::jenisKegiatanLabels()[$state] ?? $state) : '-')
                        ->badge()
                        ->color('info'),

                    TextEntry::make('nama_tanaman')
                        ->label('Nama Tanaman / Objek')
                        ->placeholder('-'),

                    TextEntry::make('petugas')
                        ->label('Petugas / Penanggung Jawab')
                        ->placeholder('-'),

                    TextEntry::make('jam_kegiatan')
                        ->label('Waktu')
                        ->state(fn ($record) => ($record->jam_mulai ? $record->jam_mulai->format('H:i') : '-') . ' s.d. ' . ($record->jam_selesai ? $record->jam_selesai->format('H:i') : '-')),

                    TextEntry::make('uraian')
                        ->label('Uraian Kegiatan')
                        ->columnSpanFull()
                        ->placeholder('-'),

                    TextEntry::make('keterangan')
                        ->label('Keterangan')
                        ->columnSpanFull()
                        ->placeholder('-'),

                    ImageEntry::make('dokumentasi')
                        ->label('Foto / Dokumentasi')
                        ->disk('public')
                        ->extraImgAttributes(['class' => 'rounded-lg object-cover'])
                        ->height(240)
                        ->columnSpanFull(),

                ]),

        ]);
    }
}
