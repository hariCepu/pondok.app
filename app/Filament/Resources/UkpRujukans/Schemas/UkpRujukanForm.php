<?php

namespace App\Filament\Resources\UkpRujukans\Schemas;

use App\Models\UkpRujukan;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UkpRujukanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('RUJUKAN RUMAH SAKIT')
                ->icon('heroicon-o-truck')
                ->collapsible()
                ->schema([

                    Grid::make(2)->schema([

                        Select::make('pasien_kesehatan_id')
                            ->label('Pasien Kesehatan')
                            ->relationship('pasienKesehatan', 'nama_lengkap')
                            ->searchable()
                            ->preload(),

                        Select::make('unit_ukp_id')
                            ->label('Unit UKP')
                            ->relationship('unit', 'nama')
                            ->searchable()
                            ->preload(),

                        DatePicker::make('tanggal')
                            ->label('Tanggal')
                            ->nullable(),

                        TimePicker::make('jam')
                            ->label('Jam')
                            ->nullable(),

                        TextInput::make('nama_rumah_sakit')
                            ->label('Nama Rumah Sakit')
                            ->maxLength(255)
                            ->nullable(),

                        Select::make('status')
                            ->label('Status')
                            ->options(UkpRujukan::statusLabels())
                            ->default('persiapan'),

                        TextInput::make('kendaraan')
                            ->label('Kendaraan')
                            ->maxLength(255)
                            ->nullable(),

                        Select::make('petugas_id')
                            ->label('Petugas')
                            ->relationship('petugas', 'nama', fn ($query) => $query->petugasKesehatan()->where('aktif', true))
                            ->searchable()
                            ->preload(),

                        Select::make('pendamping_id')
                            ->label('Pendamping')
                            ->relationship('pendamping', 'nama')
                            ->searchable()
                            ->preload(),

                        Textarea::make('alasan')
                            ->label('Alasan')
                            ->rows(3)
                            ->columnSpanFull()
                            ->nullable(),

                        Textarea::make('diagnosis')
                            ->label('Diagnosis')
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