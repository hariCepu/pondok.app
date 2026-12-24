<?php

namespace App\Filament\Resources\Gurus\Schemas;

use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class GuruForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('DATA GURU / PEMBINA')
                ->icon('heroicon-o-academic-cap')
                ->collapsible()
                ->schema([

                    Grid::make(2)->schema([

                        TextInput::make('nama')
                            ->label('Nama')
                            ->required()
                            ->columnSpan(2)
                            ->maxLength(255),

                        TextInput::make('jabatan')
                            ->label('Jabatan')
                            ->maxLength(255),

                        TextInput::make('telepon')
                            ->label('Telepon')
                            ->tel()
                            ->maxLength(20),

                        Toggle::make('aktif')
                            ->label('Aktif')
                            ->default(true),

                    ]),

                ]),

            Section::make('POSISI / KOORDINATOR')
                ->icon('heroicon-o-identification')
                ->collapsible()
                ->description('Ceklis posisi yang diampu. Guru berposisi "Petugas Kesehatan" otomatis muncul di form petugas kesehatan.')
                ->schema([

                    CheckboxList::make('posisis')
                        ->label('Posisi')
                        ->relationship('posisis', 'nama')
                        ->columns(2),

                ]),

            Section::make('POSISI PENGURUS')
                ->icon('heroicon-o-user-group')
                ->collapsible()
                ->description('Ceklis posisi apabila guru ini juga bertindak sebagai pengurus.')
                ->schema([

                    CheckboxList::make('posisiPenguruses')
                        ->label('Posisi Pengurus')
                        ->relationship('posisiPenguruses', 'nama')
                        ->columns(2),

                ]),

        ]);
    }
}
