<?php

namespace App\Filament\Resources\UkpPasienKesehatans\Schemas;

use App\Models\UkpJenisPasien;
use App\Models\UkpPasienKesehatan;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UkpPasienKesehatanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('PASIEN KESEHATAN')
                ->icon('heroicon-o-user')
                ->collapsible()
                ->schema([

                    Grid::make(2)->schema([

                        Select::make('unit_ukp_id')
                            ->label('Unit UKP')
                            ->relationship('unit', 'nama')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Select::make('pasien_type')
                            ->label('Jenis Pasien')
                            ->options(UkpJenisPasien::options())
                            ->live()
                            ->required()
                            ->helperText('Pilihan dikelola lewat menu Jenis Pasien.')
                            ->afterStateUpdated(function ($set) {
                                $set('santri_id', null);
                                $set('guru_id', null);
                                $set('tamu_id', null);
                            }),

                        Select::make('santri_id')
                            ->label('Santri')
                            ->relationship('santri', 'nama')
                            ->searchable()
                            ->preload()
                            ->nullable()
                            ->visible(fn ($get) => $get('pasien_type') === UkpJenisPasien::KODE_SANTRI),

                        Select::make('guru_id')
                            ->label('Pengurus / Pegawai / Guru')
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

                    ]),

                ]),

            Section::make('IDENTITAS TAMPILAN (otomatis dari master)')
                ->icon('heroicon-o-identification')
                ->collapsible()
                ->schema([

                    Grid::make(2)->schema([

                        TextInput::make('nama_lengkap')
                            ->label('Nama Lengkap')
                            ->helperText('Terisi otomatis dari data santri/guru/tamu, masih bisa diganti manual.'),
                        Select::make('jenis_kelamin')
                            ->options(['Laki-laki' => 'Laki-laki', 'Perempuan' => 'Perempuan'])
                            ->label('Jenis Kelamin'),

                    ]),

                    Grid::make(1)->schema([
                        Textarea::make('catatan')
                            ->rows(2),
                    ]),

                ]),

        ]);
    }
}