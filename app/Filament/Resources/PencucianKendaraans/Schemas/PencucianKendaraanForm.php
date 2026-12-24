<?php

namespace App\Filament\Resources\PencucianKendaraans\Schemas;

use App\Models\Guru;
use App\Models\PencucianKendaraan;
use App\Models\PosisiGuru;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PencucianKendaraanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('PENCUCIAN KENDARAAN')
                ->icon('heroicon-o-sparkles')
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

                        Select::make('jenis_cuci')
                            ->label('Jenis Cuci')
                            ->options(PencucianKendaraan::jenisCuciLabels())
                            ->default(PencucianKendaraan::JENIS_FULL)
                            ->required(),

                        Select::make('kategori_tempat')
                            ->label('Kategori Tempat')
                            ->options(PencucianKendaraan::kategoriTempatLabels())
                            ->default(PencucianKendaraan::TEMPAT_EKSTERNAL)
                            ->required(),

                    ]),

                    Grid::make(2)->schema([

                        TextInput::make('nama_tempat_cuci')
                            ->label('Nama Tempat / Lokasi Cuci')
                            ->maxLength(100)
                            ->nullable(),

                        TextInput::make('biaya')
                            ->label('Biaya (Rp)')
                            ->numeric()
                            ->prefix('Rp')
                            ->minValue(0)
                            ->default(0)
                            ->required(),

                    ]),

                    Grid::make(2)->schema([

                        Select::make('petugas_id')
                            ->label('Petugas / Penanggung Jawab')
                            ->options(
                                fn () => Guru::query()
                                    ->where('aktif', true)
                                    ->memilikiPosisi([PosisiGuru::KODE_KOORDINATOR_BENGKEL, PosisiGuru::KODE_SOPIR, PosisiGuru::KODE_MEKANIK])
                                    ->orderBy('nama')
                                    ->pluck('nama', 'id')
                            )
                            ->searchable()
                            ->nullable(),

                        Textarea::make('keterangan')
                            ->label('Keterangan')
                            ->rows(2)
                            ->nullable(),

                    ]),

                    FileUpload::make('bukti_kwitansi')
                        ->label('Bukti Kwitansi (Bila Ada)')
                        ->disk('public')
                        ->directory('bengkel/pencucian')
                        ->acceptedFileTypes(['application/pdf', 'image/*'])
                        ->openable()
                        ->downloadable()
                        ->maxSize(5120),

                    FileUpload::make('foto_kegiatan')
                        ->label('Foto Kegiatan')
                        ->disk('public')
                        ->directory('bengkel/pencucian/kegiatan')
                        ->image()
                        ->imageEditor()
                        ->openable()
                        ->downloadable()
                        ->maxSize(5120)
                        ->columnSpanFull()
                        ->helperText('Unggah foto dokumentasi kegiatan pencucian (opsional).'),

                ]),

        ]);
    }
}