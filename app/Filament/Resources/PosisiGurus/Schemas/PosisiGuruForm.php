<?php

namespace App\Filament\Resources\PosisiGurus\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;

class PosisiGuruForm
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
                    ->helperText('Kode penyimpanan. Kode petugas_kesehatan dipakai untuk menu Petugas Kesehatan.'),

                TextInput::make('nama')
                    ->label('Nama Posisi')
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