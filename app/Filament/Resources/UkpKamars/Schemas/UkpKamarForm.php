<?php

namespace App\Filament\Resources\UkpKamars\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UkpKamarForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('KAMAR & BED UKP')
                ->icon('heroicon-o-home-modern')
                ->collapsible()
                ->schema([

                    Grid::make(2)->schema([

                        Select::make('unit_ukp_id')
                            ->label('Unit UKP')
                            ->relationship('unit', 'nama')
                            ->searchable()
                            ->preload(),

                        TextInput::make('nama_kamar')
                            ->label('Nama Kamar')
                            ->maxLength(255)
                            ->required(),

                        TextInput::make('nama_bangunan')
                            ->label('Nama Bangunan')
                            ->maxLength(255)
                            ->nullable(),

                        Toggle::make('aktif')
                            ->label('Aktif')
                            ->default(true),

                        Textarea::make('keterangan')
                            ->label('Keterangan')
                            ->rows(3)
                            ->columnSpanFull()
                            ->nullable(),

                    ]),

                ]),

        ]);
    }
}