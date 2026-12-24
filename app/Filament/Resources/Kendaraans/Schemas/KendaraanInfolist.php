<?php

namespace App\Filament\Resources\Kendaraans\Schemas;

use App\Models\Kendaraan;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class KendaraanInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('DATA KENDARAAN')
                ->schema([

                    TextEntry::make('no_plat')
                        ->label('No. Plat')
                        ->badge(),

                    TextEntry::make('merk')
                        ->label('Merk / Nama Kendaraan'),

                    TextEntry::make('jenis_kendaraan')
                        ->label('Jenis Kendaraan')
                        ->state(fn ($record) => Kendaraan::jenisLabels()[$record->jenis_kendaraan] ?? $record->jenis_kendaraan)
                        ->badge()
                        ->color('info'),

                    TextEntry::make('tahun')
                        ->label('Tahun')
                        ->placeholder('-'),

                    TextEntry::make('warna')
                        ->label('Warna')
                        ->placeholder('-'),

                    TextEntry::make('km_terakhir')
                        ->label('Km. Terakhir')
                        ->suffix(' km')
                        ->placeholder('-'),

                    TextEntry::make('aktif')
                        ->label('Status')
                        ->state(fn ($record) => $record->aktif ? 'Aktif' : 'Nonaktif')
                        ->badge()
                        ->color(fn ($state) => $state === 'Aktif' ? 'success' : 'gray'),

                    TextEntry::make('keterangan')
                        ->label('Keterangan')
                        ->columnSpanFull()
                        ->placeholder('-'),

                    TextEntry::make('created_at')
                        ->label('Dibuat')
                        ->dateTime('d M Y H:i'),

                ])->columns(2),

        ]);
    }
}