<?php

namespace App\Filament\Resources\UkpObatMasuks\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UkpObatMasukInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('OBAT MASUK')
                ->schema([

                    TextEntry::make('obat.nama')
                        ->label('Obat'),

                    TextEntry::make('unit.nama')
                        ->label('Unit UKP'),

                    TextEntry::make('jumlah')
                        ->label('Jumlah'),

                    TextEntry::make('tanggal')
                        ->label('Tanggal')
                        ->date('d M Y'),

                    TextEntry::make('sumber')
                        ->label('Sumber'),

                    TextEntry::make('no_faktur')
                        ->label('No. Faktur'),

                    TextEntry::make('keterangan')
                        ->label('Keterangan'),

                ])->columns(2),

        ]);
    }
}