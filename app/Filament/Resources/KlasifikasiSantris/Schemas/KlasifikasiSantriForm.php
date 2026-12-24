<?php

namespace App\Filament\Resources\KlasifikasiSantris\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;

class KlasifikasiSantriForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Grid::make(2)->schema([

                TextInput::make('kode')
                    ->label('Kode')
                    ->required()
                    ->maxLength(50)
                    ->unique(ignoreRecord: true)
                    ->helperText('Kode penyimpanan klasifikasi.'),

                TextInput::make('nama')
                    ->label('Nama Klasifikasi')
                    ->required()
                    ->maxLength(255),

            ]),

            Grid::make(2)->schema([

                TextInput::make('urutan')
                    ->label('Urutan')
                    ->numeric()
                    ->default(0),

                Toggle::make('aktif')
                    ->label('Aktif')
                    ->default(true),

            ]),

            \Filament\Forms\Components\Textarea::make('keterangan')
                ->label('Keterangan')
                ->rows(2)
                ->columnSpanFull(),

        ]);
    }
}