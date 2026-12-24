<?php

namespace App\Filament\Resources\KategoriKegiatans\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class KategoriKegiatanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('DATA KATEGORI KEGIATAN')
                ->icon('heroicon-o-tag')
                ->collapsible()
                ->schema([

                    Grid::make(2)->schema([

                        TextInput::make('nama')
                            ->label('Nama Kategori')
                            ->required()
                            ->columnSpan(2)
                            ->maxLength(255),

                        Textarea::make('keterangan')
                            ->label('Keterangan')
                            ->rows(3)
                            ->columnSpanFull(),

                        Toggle::make('aktif')
                            ->label('Aktif')
                            ->default(true),

                    ]),

                ]),

        ]);
    }
}
