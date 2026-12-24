<?php

namespace App\Filament\Resources\UkpPemeriksaans\Schemas;

use App\Models\UkpPemeriksaan;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UkpPemeriksaanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('DATA PEMERIKSAAN')
                ->icon('heroicon-o-clipboard-document-list')
                ->collapsible()
                ->schema([

                    Grid::make(2)->schema([

                        Select::make('pasien_kesehatan_id')
                            ->label('Pasien')
                            ->relationship('pasienKesehatan', 'nama_lengkap')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Select::make('unit_ukp_id')
                            ->label('Unit UKP')
                            ->relationship('unit', 'nama')
                            ->searchable()
                            ->preload()
                            ->required(),

                        DatePicker::make('tanggal')
                            ->default(now())
                            ->required(),

                        TimePicker::make('jam')
                            ->default(now()->toTimeString())
                            ->seconds(false),

                        Select::make('petugas_id')
                            ->label('Petugas')
                            ->relationship('petugas', 'nama', fn ($query) => $query->petugasKesehatan()->where('aktif', true))
                            ->searchable()
                            ->preload()
                            ->nullable(),

                    ]),

                ]),

            Section::make('KELUHAN & TANDA VITAL')
                ->icon('heroicon-o-heart')
                ->collapsible()
                ->schema([

                    Textarea::make('keluhan')
                        ->label('Keluhan')
                        ->rows(3)
                        ->columnSpanFull(),

                    Grid::make(3)->schema([

                        TextInput::make('suhu')
                            ->label('Suhu (°C)')
                            ->numeric()
                            ->step('0.1'),

                        TextInput::make('tekanan_darah')
                            ->label('Tekanan Darah (mmHg)'),

                        TextInput::make('denyut_nadi')
                            ->label('Denyut Nadi (x/menit)')
                            ->numeric(),

                        TextInput::make('saturasi_oksigen')
                            ->label('Saturasi Oksigen (%)')
                            ->numeric(),

                        TextInput::make('berat_badan')
                            ->label('Berat Badan (kg)')
                            ->numeric()
                            ->step('0.1'),

                        TextInput::make('tinggi_badan')
                            ->label('Tinggi Badan (cm)')
                            ->numeric()
                            ->step('0.1'),

                    ]),

                ]),

            Section::make('DIAGNOSIS & TINDAKAN')
                ->icon('heroicon-o-document-text')
                ->collapsible()
                ->schema([

                    Grid::make(1)->schema([
                        Textarea::make('diagnosis')
                            ->label('Diagnosis / Catatan Medis')
                            ->rows(2),
                        Textarea::make('tindakan')
                            ->label('Tindakan')
                            ->rows(2),
                        Textarea::make('catatan')
                            ->label('Catatan')
                            ->rows(2),
                    ]),

                ]),

            Section::make('KEPUTUSAN PELAYANAN')
                ->icon('heroicon-o-flag')
                ->collapsible()
                ->schema([

                    Grid::make(2)->schema([

                        Select::make('keputusan')
                            ->label('Keputusan')
                            ->options(UkpPemeriksaan::keputusanLabels())
                            ->required(),

                        Select::make('status')
                            ->label('Status')
                            ->options(['proses' => 'Proses', 'selesai' => 'Selesai'])
                            ->default('selesai'),

                    ]),

                ]),

        ]);
    }
}
