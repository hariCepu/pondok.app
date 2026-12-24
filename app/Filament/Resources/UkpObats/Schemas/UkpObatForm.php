<?php

namespace App\Filament\Resources\UkpObats\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UkpObatForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('MASTER OBAT')
                ->icon('heroicon-o-squares-2x2')
                ->collapsible()
                ->schema([

                    Grid::make(2)->schema([

                        TextInput::make('kode')->required(),

                        TextInput::make('nama')->required(),

                        Select::make('unit_ukp_id')
                            ->label('Unit / Gudang')
                            ->relationship('unit', 'nama')
                            ->searchable()
                            ->preload()
                            ->required(),

                        TextInput::make('kategori')->label('Kategori'),

                        TextInput::make('satuan')->label('Satuan'),

                        TextInput::make('stok')
                            ->label('Stok')
                            ->numeric()
                            ->step('0.01')
                            ->default(0)
                            ->disabled()
                            ->helperText('Stok dikelola otomatis via transaksi stok (obat masuk/pemberian/transfer).'),

                        TextInput::make('stok_minimum')
                            ->label('Stok Minimum')
                            ->numeric()
                            ->step('0.01')
                            ->default(0),

                        TextInput::make('batch')->label('Batch'),

                        DatePicker::make('tanggal_kadaluarsa')
                            ->label('Tanggal Kadaluarsa'),

                        Toggle::make('aktif')->default(true),

                    ]),

                    Grid::make(1)->schema([
                        Textarea::make('keterangan')->rows(2),
                    ]),

                ]),

        ]);
    }
}
