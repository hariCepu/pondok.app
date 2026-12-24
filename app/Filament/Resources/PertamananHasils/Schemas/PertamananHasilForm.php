<?php

namespace App\Filament\Resources\PertamananHasils\Schemas;

use App\Models\PertamananHasil;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class PertamananHasilForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('HASIL GREEN HOUSE')
                ->icon('heroicon-o-shopping-bag')
                ->collapsible()
                ->description('Total dihitung otomatis: Jumlah x Harga Jual.')
                ->schema([

                    Grid::make(2)->schema([

                        DatePicker::make('tanggal')
                            ->label('Tanggal')
                            ->default(now())
                            ->required(),

                        Select::make('kategori')
                            ->label('Kategori Hasil')
                            ->options(PertamananHasil::kategoriLabels())
                            ->default(PertamananHasil::KATEGORI_PERKEBUNAN)
                            ->required()
                            ->live(),
                    ]),

                    Grid::make(2)->schema([

                        Select::make('lokasi_id')
                            ->label('Lokasi / Lokal')
                            ->relationship('lokasi', 'nama')
                            ->searchable()
                            ->preload()
                            ->nullable(),

                        TextInput::make('nama_hasil')
                            ->label('Nama Hasil')
                            ->placeholder('cth: Sawi panen, telur ayam, ikan lele...')
                            ->required()
                            ->maxLength(150),

                    ]),

                    Grid::make(4)->schema([

                        TextInput::make('jumlah')
                            ->label('Jumlah')
                            ->numeric()
                            ->minValue(0)
                            ->live()
                            ->afterStateUpdated(fn (Get $get, Set $set) => $set(
                                'total',
                                (float) ($get('jumlah') ?? 0) * (float) ($get('harga_jual') ?? 0)
                            ))
                            ->nullable()
                            ->columnSpan(1),

                        TextInput::make('satuan')
                            ->label('Satuan')
                            ->placeholder('kg / ekor / ikat / pcs')
                            ->maxLength(30)
                            ->nullable()
                            ->columnSpan(1),

                        TextInput::make('harga_jual')
                            ->label('Harga Jual (Rp)')
                            ->numeric()
                            ->prefix('Rp')
                            ->minValue(0)
                            ->default(0)
                            ->live()
                            ->afterStateUpdated(fn (Get $get, Set $set) => $set(
                                'total',
                                (float) ($get('jumlah') ?? 0) * (float) ($get('harga_jual') ?? 0)
                            ))
                            ->columnSpan(2),

                    ]),

                    Grid::make(4)->schema([

                        TextInput::make('total')
                            ->label('Total (Rp)')
                            ->numeric()
                            ->prefix('Rp')
                            ->disabled()
                            ->dehydrated()
                            ->columnSpan(2),

                    ]),

                    Grid::make(2)->schema([

                        FileUpload::make('dokumentasi')
                            ->label('Foto / Dokumentasi')
                            ->disk('public')
                            ->directory('pertamanan/hasil')
                            ->image()
                            ->imageEditor()
                            ->openable()
                            ->downloadable()
                            ->maxSize(5120)
                            ->helperText('Unggah foto hasil (opsional).'),

                        Textarea::make('keterangan')
                            ->label('Keterangan')
                            ->rows(3)
                            ->nullable(),

                    ]),

                ]),

        ]);
    }
}
