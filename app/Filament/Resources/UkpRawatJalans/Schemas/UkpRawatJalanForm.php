<?php

namespace App\Filament\Resources\UkpRawatJalans\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UkpRawatJalanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('RAWAT JALAN')
                ->icon('heroicon-o-clipboard-document-check')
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

                        DatePicker::make('jadwal_kontrol')
                            ->label('Jadwal Kontrol')
                            ->nullable(),

                        Select::make('status')
                            ->label('Status')
                            ->options([
                                'proses' => 'Proses',
                                'selesai' => 'Selesai',
                            ])
                            ->default('proses'),

                        Textarea::make('tindakan')
                            ->label('Tindakan')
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