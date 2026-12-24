<?php

namespace App\Filament\Resources\PemakaianKendaraans\Schemas;

use App\Models\Guru;
use App\Models\PemakaianKendaraan;
use App\Models\PosisiGuru;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PemakaianKendaraanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('PEMAKAIAN KENDARAAN')
                ->icon('heroicon-o-map')
                ->collapsible()
                ->schema([

                    Grid::make(2)->schema([

                        DatePicker::make('tanggal')
                            ->label('Tanggal')
                            ->default(now())
                            ->required(),

                        Select::make('kendaraan_id')
                            ->label('Kendaraan')
                            ->relationship('kendaraan', 'no_plat')
                            ->searchable()
                            ->preload()
                            ->required(),

                    ]),

                    Grid::make(2)->schema([

                        Select::make('peminjam_id')
                            ->label('Peminjam')
                            ->relationship('peminjam', 'nama')
                            ->searchable()
                            ->preload()
                            ->nullable(),

                        Select::make('sopir_id')
                            ->label('Sopir')
                            ->options(
                                fn () => Guru::query()
                                    ->where('aktif', true)
                                    ->memilikiPosisi([PosisiGuru::KODE_SOPIR, PosisiGuru::KODE_KOORDINATOR_SOPIR])
                                    ->orderBy('nama')
                                    ->pluck('nama', 'id')
                            )
                            ->searchable()
                            ->nullable(),

                    ]),

                    Grid::make(2)->schema([

                        TextInput::make('keperluan')
                            ->label('Keperluan')
                            ->placeholder('cth: Antar santri berobat, pembelian perlengkapan.')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('tujuan')
                            ->label('Tujuan')
                            ->maxLength(255)
                            ->nullable(),

                    ]),

                    Grid::make(4)->schema([

                        TextInput::make('km_awal')
                            ->label('Km. Awal')
                            ->numeric()
                            ->suffix('km')
                            ->nullable(),

                        TextInput::make('km_akhir')
                            ->label('Km. Akhir')
                            ->numeric()
                            ->suffix('km')
                            ->nullable(),

                        TimePicker::make('jam_berangkat')
                            ->label('Jam Berangkat')
                            ->nullable(),

                        TimePicker::make('jam_kembali')
                            ->label('Jam Kembali')
                            ->nullable(),

                    ]),

                    Grid::make(2)->schema([

                        Select::make('status')
                            ->label('Status')
                            ->options(PemakaianKendaraan::statusLabels())
                            ->default(PemakaianKendaraan::STATUS_BERJALAN)
                            ->required(),

                        Textarea::make('keterangan')
                            ->label('Keterangan')
                            ->rows(2)
                            ->nullable(),

                    ]),

                ]),

        ]);
    }
}