<?php

namespace App\Filament\Resources\UkpMonitoringInaps\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UkpMonitoringInapForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('MONITORING RAWAT INAP')
                ->icon('heroicon-o-heart')
                ->collapsible()
                ->schema([

                    Grid::make(2)->schema([

                        Select::make('rawat_inap_id')
                            ->label('Rawat Inap')
                            ->relationship('rawatInap', 'id')
                            ->searchable()
                            ->preload()
                            ->getOptionLabelFromRecordUsing(
                                fn ($record) => '#'.$record->id.' - '.($record->pasienKesehatan?->nama_display ?? 'Pasien')
                            ),

                        Select::make('petugas_id')
                            ->label('Petugas')
                            ->relationship('petugas', 'nama', fn ($query) => $query->petugasKesehatan()->where('aktif', true))
                            ->searchable()
                            ->preload(),

                        DatePicker::make('tanggal')
                            ->label('Tanggal')
                            ->nullable(),

                        TimePicker::make('jam')
                            ->label('Jam')
                            ->nullable(),

                        TextInput::make('suhu')
                            ->label('Suhu')
                            ->nullable(),

                        TextInput::make('tekanan_darah')
                            ->label('Tekanan Darah')
                            ->nullable(),

                        TextInput::make('denyut_nadi')
                            ->label('Denyut Nadi')
                            ->nullable(),

                        TextInput::make('saturasi_oksigen')
                            ->label('Saturasi Oksigen')
                            ->nullable(),

                        Textarea::make('kondisi')
                            ->label('Kondisi')
                            ->rows(3)
                            ->columnSpanFull()
                            ->nullable(),

                        Textarea::make('tindakan')
                            ->label('Tindakan')
                            ->rows(3)
                            ->columnSpanFull()
                            ->nullable(),

                        TextInput::make('obat')
                            ->label('Obat')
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