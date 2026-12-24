<?php

namespace App\Filament\Resources\PertamananLokasis\Schemas;

use App\Models\PertamananLokasi;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PertamananLokasiInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('DATA LOKASI PERTAMANAN')
                ->columns(2)
                ->schema([

                    TextEntry::make('nama')
                        ->label('Nama Lokasi / Lokal'),

                    TextEntry::make('jenis_lokasi')
                        ->label('Jenis Lokasi')
                        ->formatStateUsing(fn (?string $state) => $state ? (PertamananLokasi::jenisLokasiLabels()[$state] ?? $state) : '-')
                        ->badge()
                        ->color('info'),

                    TextEntry::make('luas')
                        ->label('Luas')
                        ->placeholder('-'),

                    TextEntry::make('aktif')
                        ->label('Status')
                        ->formatStateUsing(fn ($state) => $state ? 'Aktif' : 'Nonaktif')
                        ->badge()
                        ->color(fn ($state) => $state ? 'success' : 'gray'),

                    TextEntry::make('lokasi_detail')
                        ->label('Detail Lokasi')
                        ->columnSpanFull()
                        ->placeholder('-'),

                ]),

        ]);
    }
}
