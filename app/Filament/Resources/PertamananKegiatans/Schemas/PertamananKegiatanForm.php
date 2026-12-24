<?php

namespace App\Filament\Resources\PertamananKegiatans\Schemas;

use App\Models\Guru;
use App\Models\PertamananKegiatan;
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

class PertamananKegiatanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('KEGIATAN PERTAMANAN')
                ->icon('heroicon-o-squares-2x2')
                ->collapsible()
                ->schema([

                    Grid::make(2)->schema([

                        DatePicker::make('tanggal')
                            ->label('Tanggal')
                            ->default(now())
                            ->required(),

                        Select::make('lokasi_id')
                            ->label('Lokasi / Lokal Green House')
                            ->relationship('lokasi', 'nama')
                            ->searchable()
                            ->preload()
                            ->required(),

                    ]),

                    Grid::make(2)->schema([

                        Select::make('jenis_kegiatan')
                            ->label('Jenis Kegiatan')
                            ->options(PertamananKegiatan::jenisKegiatanLabels())
                            ->default(PertamananKegiatan::JENIS_PENANAMAN)
                            ->required(),

                        TextInput::make('nama_tanaman')
                            ->label('Nama Tanaman / Objek')
                            ->placeholder('cth: Sawi, tomat, lele, ayam, kangkung...')
                            ->maxLength(100)
                            ->nullable(),

                    ]),

                    Grid::make(3)->schema([

                        Select::make('petugas')
                            ->label('Petugas / Penanggung Jawab')
                            ->options(
                                fn () => Guru::query()
                                    ->where('aktif', true)
                                    ->memilikiPosisi([PosisiGuru::KODE_KOORDINATOR_PERTAMANAN, PosisiGuru::KODE_PERTAMANAN])
                                    ->orderBy('nama')
                                    ->pluck('nama', 'nama')
                            )
                            ->searchable()
                            ->nullable(),

                        TimePicker::make('jam_mulai')
                            ->label('Jam Mulai')
                            ->nullable(),

                        TimePicker::make('jam_selesai')
                            ->label('Jam Selesai')
                            ->nullable(),

                    ]),

                    Textarea::make('uraian')
                        ->label('Uraian Kegiatan')
                        ->rows(3)
                        ->columnSpanFull()
                        ->nullable(),

                    Grid::make(2)->schema([

                        FileUpload::make('dokumentasi')
                            ->label('Foto / Dokumentasi Kegiatan')
                            ->disk('public')
                            ->directory('pertamanan/kegiatan')
                            ->image()
                            ->imageEditor()
                            ->openable()
                            ->downloadable()
                            ->maxSize(5120)
                            ->helperText('Unggah foto dokumentasi kegiatan (opsional).'),

                        Textarea::make('keterangan')
                            ->label('Keterangan')
                            ->rows(3)
                            ->nullable(),

                    ]),

                ]),

        ]);
    }
}
