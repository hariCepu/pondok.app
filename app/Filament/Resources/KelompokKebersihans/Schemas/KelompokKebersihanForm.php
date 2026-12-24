<?php

namespace App\Filament\Resources\KelompokKebersihans\Schemas;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class KelompokKebersihanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama')
                    ->label('Nama Kelompok')
                    ->required()
                    ->maxLength(255),

                Textarea::make('deskripsi')
                    ->label('Deskripsi')
                    ->rows(2),

                Repeater::make('fasilitas')
                    ->label('Daftar Fasilitas')
                    ->relationship()
                    ->schema([
                        TextInput::make('nama_fasilitas')
                            ->label('Nama Fasilitas')
                            ->required()
                            ->maxLength(255),

                        Repeater::make('items')
                            ->label('Item Pengecekan')
                            ->relationship()
                            ->schema([
                                TextInput::make('nama_item')
                                    ->label('Nama Item')
                                    ->required()
                                    ->maxLength(255),
                            ])
                            ->addActionLabel('Tambah Item')
                            ->defaultItems(0)
                            ->collapsible(),
                    ])
                    ->addActionLabel('Tambah Fasilitas')
                    ->reorderable()
                    ->defaultItems(0)
                    ->collapsible(),
            ]);
    }
}
