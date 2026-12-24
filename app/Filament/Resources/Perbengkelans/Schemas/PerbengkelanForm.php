<?php

namespace App\Filament\Resources\Perbengkelans\Schemas;

use App\Models\Guru;
use App\Models\PosisiGuru;
use App\Models\Perbengkelan;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PerbengkelanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('DATA PERBAIKAN KENDARAAN')
                ->icon('heroicon-o-wrench')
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
                            ->required()
                            ->helperText('Dipilih dari daftar kendaraan.')

                    ]),

                    Grid::make(2)->schema([

                        Select::make('jenis_perbaikan_id')
                            ->label('Jenis Perbaikan')
                            ->relationship('jenisPerbaikan', 'nama')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Select::make('kategori_bengkel')
                            ->label('Kategori Bengkel')
                            ->options(Perbengkelan::kategoriLabels())
                            ->default(Perbengkelan::KATEGORI_INTERNAL)
                            ->required(),

                    ]),

                    Grid::make(2)->schema([

                        TextInput::make('nama_bengkel')
                            ->label('Nama Bengkel')
                            ->placeholder('Nama bengkel jika dari luar.')
                            ->maxLength(100)
                            ->nullable(),

                        Select::make('status')
                            ->label('Status')
                            ->options(Perbengkelan::statusLabels())
                            ->default(Perbengkelan::STATUS_ANTRIAN)
                            ->required(),

                    ]),

                    Textarea::make('uraian')
                        ->label('Uraian Perbaikan')
                        ->placeholder('cth: Ganti oli mesin, kanvas rem depan, tune up...')
                        ->rows(3)
                        ->required()
                        ->columnSpanFull(),

                    Grid::make(2)->schema([

                        TextInput::make('biaya')
                            ->label('Biaya (Rp)')
                            ->numeric()
                            ->prefix('Rp')
                            ->minValue(0)
                            ->default(0)
                            ->required(),

                        Select::make('penanggung_jawab_id')
                            ->label('Penanggung Jawab')
                            ->options(
                                fn () => Guru::query()
                                    ->where('aktif', true)
                                    ->memilikiPosisi([PosisiGuru::KODE_KOORDINATOR_BENGKEL, PosisiGuru::KODE_MEKANIK])
                                    ->orderBy('nama')
                                    ->pluck('nama', 'id')
                            )
                            ->searchable()
                            ->nullable(),

                    ]),

                    Grid::make(2)->schema([

                        FileUpload::make('bukti_foto')
                            ->label('Bukti Foto Perbaikan')
                            ->disk('public')
                            ->directory('bengkel/perbengkelan')
                            ->image()
                            ->imageEditor()
                            ->openable()
                            ->downloadable()
                            ->maxSize(5120),

                        FileUpload::make('foto_kegiatan')
                            ->label('Foto Kegiatan')
                            ->disk('public')
                            ->directory('bengkel/perbengkelan/kegiatan')
                            ->image()
                            ->imageEditor()
                            ->openable()
                            ->downloadable()
                            ->maxSize(5120),

                        Textarea::make('catatan')
                            ->label('Catatan')
                            ->rows(3)
                            ->columnSpanFull()
                            ->nullable(),

                    ]),

                ]),

        ]);
    }
}