<?php

namespace App\Filament\Resources\JadwalKegiatans\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class JadwalKegiatanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('JADWAL KEGIATAN')
                ->icon('heroicon-o-clock')
                ->collapsible()
                ->schema([

                    Grid::make(2)->schema([

                        Select::make('kegiatan_id')
                            ->label('Kegiatan')
                            ->relationship('kegiatan', 'nama')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->columnSpan(2),

                        Select::make('hari')
                            ->label('Hari')
                            ->options([
                                'senin' => 'Senin',
                                'selasa' => 'Selasa',
                                'rabu' => 'Rabu',
                                'kamis' => 'Kamis',
                                'jumat' => 'Jumat',
                                'sabtu' => 'Sabtu',
                                'minggu' => 'Minggu',
                            ])
                            ->required(),

                        Grid::make(2)->schema([
                            TimePicker::make('jam_mulai')
                                ->label('Jam Mulai')
                                ->seconds(false)
                                ->required(),

                            TimePicker::make('jam_selesai')
                                ->label('Jam Selesai')
                                ->seconds(false)
                                ->required(),
                        ]),

                    ]),

                ]),

            Section::make('PEMBINA & PESERTA')
                ->icon('heroicon-o-users')
                ->collapsible()
                ->schema([

                    Grid::make(2)->schema([

                        Select::make('guru_id')
                            ->label('Guru / Pembina Utama')
                            ->relationship('guru', 'nama')
                            ->searchable()
                            ->preload(),

                        Select::make('kamar_santri_id')
                            ->label('Kelas / Kelompok Peserta')
                            ->relationship('kamarSantri', 'nama_kamar')
                            ->searchable()
                            ->preload(),

                        Select::make('pembinaPendamping')
                            ->label('Pembina Pendamping')
                            ->multiple()
                            ->relationship('pembinaPendamping', 'nama')
                            ->searchable()
                            ->preload(),

                        TextInput::make('lokasi')
                            ->label('Lokasi')
                            ->maxLength(255),

                        TextInput::make('toleransi_menit')
                            ->label('Toleransi Keterlambatan (menit)')
                            ->numeric()
                            ->default(0)
                            ->minValue(0)
                            ->maxValue(180),

                        Toggle::make('aktif')
                            ->label('Status Aktif')
                            ->default(true),

                    ]),

                ]),

        ]);
    }
}
