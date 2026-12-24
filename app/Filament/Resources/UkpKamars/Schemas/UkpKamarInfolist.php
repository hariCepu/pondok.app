<?php

namespace App\Filament\Resources\UkpKamars\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UkpKamarInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('KAMAR & BED UKP')
                ->schema([

                    TextEntry::make('unit.nama')
                        ->label('Unit UKP'),

                    TextEntry::make('nama_kamar')
                        ->label('Nama Kamar'),

                    TextEntry::make('nama_bangunan')
                        ->label('Nama Bangunan'),

                    TextEntry::make('keterangan')
                        ->label('Keterangan'),

                    TextEntry::make('aktif')
                        ->label('Aktif')
                        ->badge()
                        ->formatStateUsing(fn ($state) => $state ? 'Aktif' : 'Tidak Aktif')
                        ->color(fn ($state) => $state ? 'success' : 'gray'),

                ])->columns(2),

        ]);
    }
}