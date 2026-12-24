<?php

namespace App\Filament\Resources\UkpRawatInaps\Schemas;

use App\Models\UkpRawatInap;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UkpRawatInapForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('DATA RAWAT INAP')
                ->icon('heroicon-o-academic-cap')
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

                        Select::make('bed_id')
                            ->label('Tempat Tidur (Bed)')
                            ->relationship('bed', 'nama_bed')
                            ->searchable()
                            ->preload()
                            ->nullable(),

                        Select::make('petugas_id')
                            ->label('Petugas')
                            ->relationship('petugas', 'nama', fn ($query) => $query->petugasKesehatan()->where('aktif', true))
                            ->searchable()
                            ->preload()
                            ->nullable(),

                        DatePicker::make('tanggal_masuk')
                            ->label('Tanggal Masuk')
                            ->default(now())
                            ->required(),

                        TimePicker::make('jam_masuk')
                            ->label('Jam Masuk')
                            ->seconds(false),

                        DatePicker::make('tanggal_keluar')
                            ->label('Tanggal Keluar'),

                        Select::make('status')
                            ->label('Status')
                            ->options(UkpRawatInap::statusLabels())
                            ->default('dirawat'),

                    ]),

                    Grid::make(1)->schema([
                        Textarea::make('diagnosis')
                            ->label('Diagnosis')
                            ->rows(2),
                        Textarea::make('catatan')
                            ->label('Catatan')
                            ->rows(2),
                    ]),

                ]),

        ]);
    }
}
