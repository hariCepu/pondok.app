<?php

namespace App\Filament\Resources\Kamars\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class KamarForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextInput::make('nama_kamar')
                    ->label('Nama Kamar')
                    ->required()
                    ->maxLength(255),

                Select::make('tipe_kamar_id')
                    ->label('Tipe Kamar')
                    ->relationship('tipeKamar', 'nama')
                    ->required()
                    ->searchable()
                    ->preload(),

                Select::make('status_kamar_id')
                    ->label('Status Kamar')
                    ->relationship('statusKamar', 'nama')
                    ->searchable()
                    ->preload(),

                Select::make('kategori_tamu_id')
                    ->label('Kategori Tamu')
                    ->relationship('kategoriTamu', 'nama')
                    ->searchable()
                    ->preload(),

                Textarea::make('keterangan')
                    ->label('Keterangan')
                    ->rows(3),

            ]);
    }
}
