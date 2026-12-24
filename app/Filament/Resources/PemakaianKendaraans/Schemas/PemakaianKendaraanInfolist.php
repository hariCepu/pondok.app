<?php

namespace App\Filament\Resources\PemakaianKendaraans\Schemas;

use App\Models\PemakaianKendaraan;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PemakaianKendaraanInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('PEMAKAIAN KENDARAAN')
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

                    TextEntry::make('peminjam')
                        ->label('Peminjam')
                        ->state(fn ($record) => $record->peminjam?->nama ?? '-')
                        ->placeholder('-'),

                    TextEntry::make('sopir')
                        ->label('Sopir')
                        ->state(fn ($record) => $record->sopir?->nama ?? '-')
                        ->placeholder('-'),

                    TextEntry::make('keperluan')
                        ->label('Keperluan')
                        ->columnSpanFull(),

                    TextEntry::make('tujuan')
                        ->label('Tujuan')
                        ->columnSpanFull()
                        ->placeholder('-'),

                    TextEntry::make('km_awal')
                        ->label('Km. Awal')
                        ->suffix(' km')
                        ->placeholder('-'),

                    TextEntry::make('km_akhir')
                        ->label('Km. Akhir')
                        ->suffix(' km')
                        ->placeholder('-'),

                    TextEntry::make('jam_berangkat')
                        ->label('Jam Berangkat')
                        ->time('H:i')
                        ->placeholder('-'),

                    TextEntry::make('jam_kembali')
                        ->label('Jam Kembali')
                        ->time('H:i')
                        ->placeholder('-'),

                    TextEntry::make('status')
                        ->label('Status')
                        ->formatStateUsing(fn (?string $state) => $state ? (PemakaianKendaraan::statusLabels()[$state] ?? $state) : '-')
                        ->badge()
                        ->color(fn (?string $state) => $state === PemakaianKendaraan::STATUS_SELESAI ? 'success' : 'warning'),

                    TextEntry::make('keterangan')
                        ->label('Keterangan')
                        ->columnSpanFull()
                        ->placeholder('-'),

                ]),

        ]);
    }
}