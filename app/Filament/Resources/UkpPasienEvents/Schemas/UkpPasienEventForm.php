<?php

namespace App\Filament\Resources\UkpPasienEvents\Schemas;

use App\Models\UkpJenisPasien;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UkpPasienEventForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('PASIEN EVENT')
                ->icon('heroicon-o-calendar-days')
                ->collapsible()
                ->schema([

                    Grid::make(2)->schema([

                        Select::make('event_kesehatan_id')
                            ->label('Event Kesehatan')
                            ->relationship('eventKesehatan', 'nama_event')
                            ->searchable()
                            ->preload(),

                        Select::make('pasien_type')
                            ->label('Jenis Pasien')
                            ->options(UkpJenisPasien::options())
                            ->live(),

                        Select::make('santri_id')
                            ->label('Santri')
                            ->relationship('santri', 'nama')
                            ->searchable()
                            ->preload()
                            ->nullable()
                            ->visible(fn ($get) => $get('pasien_type') === UkpJenisPasien::KODE_SANTRI),

                        Select::make('guru_id')
                            ->label('Guru')
                            ->relationship('guru', 'nama')
                            ->searchable()
                            ->preload()
                            ->nullable()
                            ->visible(fn ($get) => $get('pasien_type') === UkpJenisPasien::KODE_GURU),

                        Select::make('tamu_id')
                            ->label('Tamu')
                            ->relationship('tamu', 'nama_tamu')
                            ->searchable()
                            ->preload()
                            ->nullable()
                            ->visible(fn ($get) => $get('pasien_type') === UkpJenisPasien::KODE_TAMU),

                        TextInput::make('nama_peserta_luar')
                            ->label('Nama Peserta Luar')
                            ->maxLength(255)
                            ->nullable()
                            ->visible(fn ($get) => in_array($get('pasien_type'), UkpJenisPasien::kodeSumberMaster(), true) === false),

                        Select::make('jenis_kelamin')
                            ->label('Jenis Kelamin')
                            ->options([
                                'Laki-laki' => 'Laki-laki',
                                'Perempuan' => 'Perempuan',
                            ]),
                            
                        Select::make('status_akhir')
                            ->label('Status Akhir')
                            ->options(\App\Models\UkpPasienEvent::statusAkhirLabels()),

                    ]),

                ]),

            Section::make('DETAIL KEJADIAN')
                ->icon('heroicon-o-heart')
                ->collapsible()
                ->schema([

                    Grid::make(2)->schema([

                        DateTimePicker::make('waktu_kejadian')
                            ->label('Waktu Kejadian')
                            ->nullable(),

                        TextInput::make('lokasi')
                            ->label('Lokasi')
                            ->maxLength(255)
                            ->nullable(),

                        Select::make('petugas_id')
                            ->label('Petugas')
                            ->relationship('petugas', 'nama', fn ($query) => $query->petugasKesehatan()->where('aktif', true))
                            ->searchable()
                            ->preload(),

                        Textarea::make('keluhan')
                            ->label('Keluhan')
                            ->rows(3)
                            ->columnSpanFull()
                            ->nullable(),

                        Textarea::make('pemeriksaan')
                            ->label('Pemeriksaan')
                            ->rows(3)
                            ->columnSpanFull()
                            ->nullable(),

                        Textarea::make('tindakan')
                            ->label('Tindakan')
                            ->rows(3)
                            ->columnSpanFull()
                            ->nullable(),

                        Textarea::make('obat')
                            ->label('Obat')
                            ->rows(3)
                            ->columnSpanFull()
                            ->nullable(),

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