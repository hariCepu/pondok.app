<?php

namespace App\Filament\Resources\UkpJenisPasiens\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;

class UkpJenisPasienForm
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
                    ->helperText('Kode tersimpan di data pasien. Contoh: santri, guru, tamu.'),

                TextInput::make('nama')
                    ->label('Nama Jenis Pasien')
                    ->required()
                    ->maxLength(255),

            ]),

            Grid::make(2)->schema([

                TextInput::make('urutan')
                    ->label('Urutan')
                    ->numeric()
                    ->default(0)
                    ->helperText('Urutan tampil pada dropdown.'),

                Toggle::make('aktif')
                    ->label('Aktif')
                    ->default(true)
                    ->helperText('Nonaktif agar tidak dipakai di dropdown.'),

            ]),

            \Filament\Forms\Components\Textarea::make('keterangan')
                ->label('Keterangan')
                ->rows(2)
                ->columnSpanFull(),

        ]);
    }
}