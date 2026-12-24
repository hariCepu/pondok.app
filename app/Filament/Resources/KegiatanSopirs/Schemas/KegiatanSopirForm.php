<?php

namespace App\Filament\Resources\KegiatanSopirs\Schemas;

use App\Models\Guru;
use App\Models\KegiatanSopir;
use App\Models\PosisiGuru;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class KegiatanSopirForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('KEGIATAN SOPIR')
                ->icon('heroicon-o-clipboard-document-list')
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

                        Select::make('jenis_kegiatan')
                            ->label('Jenis Kegiatan')
                            ->options(KegiatanSopir::jenisKegiatanLabels())
                            ->default(KegiatanSopir::JENIS_ANTAR_JEMPUT)
                            ->required(),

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

                        TextInput::make('tujuan')
                            ->label('Tujuan')
                            ->placeholder('cth: Bandara Juanda, Ponpes Al-Hidayah, dll.')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('penumpang')
                            ->label('Penumpang')
                            ->placeholder('Nama orang / rombongan yang diangkut.')
                            ->maxLength(255)
                            ->nullable(),

                    ]),

                    Grid::make(4)->schema([

                        TimePicker::make('jam_berangkat')
                            ->label('Jam Berangkat')
                            ->nullable(),

                        TimePicker::make('jam_pulang')
                            ->label('Jam Pulang')
                            ->nullable(),

                        TextInput::make('jarak_tempuh')
                            ->label('Jarak Tempuh')
                            ->numeric()
                            ->suffix('km')
                            ->nullable()
                            ->columnSpan(2),

                    ]),

                    Textarea::make('keterangan')
                        ->label('Keterangan')
                        ->rows(2)
                        ->columnSpanFull()
                        ->nullable(),

                    FileUpload::make('foto_kegiatan')
                        ->label('Foto Kegiatan')
                        ->disk('public')
                        ->directory('sopir/kegiatan')
                        ->image()
                        ->imageEditor()
                        ->openable()
                        ->downloadable()
                        ->maxSize(5120)
                        ->columnSpanFull()
                        ->helperText('Unggah foto dokumentasi kegiatan (opsional).'),

                ]),

        ]);
    }
}