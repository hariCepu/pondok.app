<?php

namespace App\Filament\Resources\JadwalMakans\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class JadwalMakanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('JADWAL MAKAN')
                ->schema([

                    Grid::make(2)->schema([

                        TextInput::make('nama')
                            ->required()
                            ->maxLength(255),

                        Toggle::make('is_active')
                            ->label('Aktif')
                            ->default(true),

                        TimePicker::make('jam_mulai')
                            ->label('Jam Mulai')
                            ->required(),

                        TimePicker::make('jam_selesai')
                            ->label('Jam Selesai')
                            ->required(),

                        Textarea::make('keterangan')
                            ->columnSpanFull()
                            ->rows(3),

                    ]),

                ]),
        ]);
    }
}
