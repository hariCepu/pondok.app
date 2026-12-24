<?php

namespace App\Filament\Resources\Santris\Schemas;

use App\Models\Santri;
use Carbon\Carbon;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class SantriForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('DATA SANTRI')
                ->icon('heroicon-o-user')
                ->collapsible()
                ->schema([

                    Grid::make(2)->schema([

                        TextInput::make('nama')
                            ->required()
                            ->columnSpan(2),

                        DatePicker::make('tanggal_lahir')
                            ->live()
                            ->afterStateUpdated(fn ($state, Set $set) => $set('umur', Carbon::parse($state)->age)
                            ),

                        TextInput::make('umur')
                            ->numeric()
                            ->readOnly(),

                        TextInput::make('asal')
                            ->required()
                            ->columnSpan(2),

                        TextInput::make('wali')
                            ->required()
                            ->columnSpan(2),

                        TextInput::make('nomor_hp')
                            ->label('Nomor HP')
                            ->tel()
                            ->maxLength(20)
                            ->columnSpan(2),

                        Select::make('tipe_boarding')
                            ->label('Tipe / Sistem Boarding')
                            ->options(Santri::tipeBoardingLabels())
                            ->placeholder('Pilih tipe boarding...')
                            ->searchable()
                            ->nullable()
                            ->columnSpan(2),

                        // RFID SCAN
                        TextInput::make('rfid')
                            ->label('RFID (Tap Kartu)')
                            ->live()
                            ->autofocus()
                            ->maxLength(100),

                        // QR CODE
                        TextInput::make('qrcode')
                            ->label('QRCode')
                            ->disabled()
                            ->dehydrated(),

                        FileUpload::make('foto')
                            ->image()
                            ->directory('santri')
                            ->columnSpanFull(),

                    ]),

                ]),

            Section::make('STATUS')
                ->icon('heroicon-o-check-circle')
                ->collapsible()
                ->schema([

                    Grid::make(2)->schema([

                        Select::make('status_id')
                            ->relationship('status', 'nama')
                            ->required(),

                    ]),

                    Grid::make(2)->schema([

                        Select::make('rfid_status')
                            ->label('Status RFID')
                            ->options([
                                'aktif' => 'Aktif',
                                'nonaktif' => 'Nonaktif',
                            ])
                            ->default('aktif')
                            ->required(),

                        Select::make('qrcode_status')
                            ->label('Status QRCode')
                            ->options([
                                'aktif' => 'Aktif',
                                'nonaktif' => 'Nonaktif',
                            ])
                            ->default('aktif')
                            ->required(),

                    ]),

                ]),

            Section::make('KAMAR / KELOMPOK SANTRI')
                ->icon('heroicon-o-building-office-2')
                ->collapsible()
                ->schema([

                    Grid::make(2)->schema([

                        Select::make('kamar_santri_id')
                            ->label('Nama Kamar / Kelompok')
                            ->placeholder('Pilih kamar santri...')
                            ->relationship('kamarSantri', 'nama_kamar')
                            ->searchable()
                            ->preload()
                            ->createOptionForm([
                                TextInput::make('nama_kamar')
                                    ->label('Nama Kamar / Kelompok')
                                    ->required()
                                    ->maxLength(255),
                                Textarea::make('keterangan')
                                    ->label('Keterangan')
                                    ->rows(2),
                            ])
                            ->createOptionAction(fn ($action) => $action
                                ->label('+ Tambah Kamar Baru')),

                    ]),

                ]),

            Section::make('KLASIFIKASI PEMBELAJARAN')
                ->icon('heroicon-o-bars-3-bottom-left')
                ->collapsible()
                ->description('Ditetapkan setelah santri mendaftar dan mengikuti pembelajaran. Pilihan dikelola di MASTER DATA → Klasifikasi Santri.')
                ->schema([

                    Select::make('klasifikasi_santri_id')
                        ->label('Klasifikasi Santri')
                        ->relationship('klasifikasiSantri', 'nama')
                        ->placeholder('Belum ada klasifikasi...')
                        ->searchable()
                        ->preload()
                        ->nullable()
                        ->columnSpan(2),

                ]),

            Section::make('PELAJAR')
                ->icon('heroicon-o-academic-cap')
                ->collapsible()
                ->schema([

                    Grid::make(2)->schema([

                        Select::make('pelajar_id')
                            ->relationship('pelajar', 'nama'),

                        TextInput::make('nis')
                            ->required()
                            ->unique(ignoreRecord: true),

                    ]),

                ]),

        ]);
    }
}
