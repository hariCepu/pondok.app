<?php

namespace App\Filament\Resources\KamarSantris\Schemas;

use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class KamarSantriInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('nama_kamar')
                    ->label('Nama Kamar / Kelompok'),

                TextEntry::make('santris_count')
                    ->label('Jumlah Santri')
                    ->counts('santris')
                    ->badge()
                    ->color('success'),

                TextEntry::make('keterangan')
                    ->label('Keterangan'),

                RepeatableEntry::make('santris')
                    ->label('Daftar Santri Di Kamar Ini')
                    ->schema([
                        TextEntry::make('nama')
                            ->label('Nama Santri'),

                        TextEntry::make('nis')
                            ->label('NIS'),

                        TextEntry::make('status.nama')
                            ->label('Status'),

                        TextEntry::make('pelajar.nama')
                            ->label('Pendidikan'),
                    ]),
            ]);
    }
}
