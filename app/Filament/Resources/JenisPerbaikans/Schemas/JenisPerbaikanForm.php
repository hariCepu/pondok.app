<?php

namespace App\Filament\Resources\JenisPerbaikans\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;

class JenisPerbaikanForm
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
                    ->helperText('Kode penyimpanan jenis perbaikan.'),

                TextInput::make('nama')
                    ->label('Nama Jenis Perbaikan')
                    ->required()
                    ->maxLength(100),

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

            Textarea::make('keterangan')
                ->label('Keterangan')
                ->rows(2)
                ->columnSpanFull(),

        ]);
    }
}