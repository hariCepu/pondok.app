<?php

namespace App\Filament\Resources\UkpObatMasuks\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UkpObatMasukForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('OBAT MASUK')
                ->icon('heroicon-o-inbox-arrow-down')
                ->collapsible()
                ->schema([

                    Grid::make(2)->schema([

                        Select::make('obat_id')
                            ->label('Obat')
                            ->relationship('obat', 'nama')
                            ->searchable()
                            ->preload(),

                        Select::make('unit_ukp_id')
                            ->label('Unit UKP')
                            ->relationship('unit', 'nama')
                            ->searchable()
                            ->preload(),

                        TextInput::make('jumlah')
                            ->label('Jumlah')
                            ->numeric()
                            ->nullable(),

                        DatePicker::make('tanggal')
                            ->label('Tanggal')
                            ->nullable(),

                        TextInput::make('sumber')
                            ->label('Sumber')
                            ->maxLength(255)
                            ->nullable(),

                        TextInput::make('no_faktur')
                            ->label('No. Faktur')
                            ->maxLength(255)
                            ->nullable(),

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