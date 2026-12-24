<?php

namespace App\Filament\Resources\UkpEventKesehatans\Schemas;

use App\Models\Guru;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UkpEventKesehatanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('EVENT / KEGIATAN')
                ->icon('heroicon-o-calendar-days')
                ->collapsible()
                ->schema([

                    Grid::make(2)->schema([

                        TextInput::make('nama_event')
                            ->label('Nama Event / Kegiatan')
                            ->required(),

                        Select::make('kegiatan_id')
                            ->label('Master Kegiatan (opsional)')
                            ->relationship('kegiatan', 'nama')
                            ->searchable()
                            ->preload()
                            ->nullable(),

                        DatePicker::make('tanggal_event')
                            ->label('Tanggal Event')
                            ->default(now())
                            ->required(),

                        TextInput::make('lokasi_event')
                            ->label('Lokasi Event'),

                        Select::make('penanggung_jawab_id')
                            ->label('Penanggung Jawab')
                            ->relationship('penanggungJawab', 'nama')
                            ->searchable()
                            ->preload()
                            ->nullable(),

                        Select::make('petugas_kesehatan')
                            ->label('Petugas Kesehatan')
                            ->options(fn () => Guru::petugasKesehatan()->where('aktif', true)->orderBy('nama')->pluck('nama', 'id'))
                            ->multiple()
                            ->searchable()
                            ->nullable(),

                        Toggle::make('aktif')
                            ->default(true),

                    ]),

                    Grid::make(1)->schema([
                        Textarea::make('catatan')
                            ->label('Catatan')
                            ->rows(2),
                    ]),

                ]),

        ]);
    }
}
