<?php

namespace App\Filament\Resources\KelompokKebersihans\Schemas;

use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class KelompokKebersihanInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('nama')
                    ->label('Nama Kelompok'),

                TextEntry::make('deskripsi')
                    ->label('Deskripsi'),

                RepeatableEntry::make('fasilitas')
                    ->label('Daftar Fasilitas')
                    ->schema([
                        TextEntry::make('nama_fasilitas'),

                        RepeatableEntry::make('items')
                            ->label('Item Pengecekan')
                            ->schema([
                                TextEntry::make('nama_item'),
                            ]),
                    ]),
            ]);
    }
}
