<?php

namespace App\Filament\Resources\UkpKasKecils\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use App\Models\UkpKasKecil;

class UkpKasKecilForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('KAS KECIL')
                ->icon('heroicon-o-banknotes')
                ->collapsible()
                ->description('Setiap pemasukan / pengeluaran diisi sebagai satu baris transaksi tersendiri. Saldo dihitung otomatis per baris.')
                ->schema([

                    Grid::make(2)->schema([

                        DatePicker::make('tanggal')
                            ->label('Tanggal')
                            ->default(now())
                            ->required(),

                        Select::make('unit_ukp_id')
                            ->label('Unit UKP')
                            ->relationship('unit', 'nama')
                            ->searchable()
                            ->preload()
                            ->nullable(),

                    ]),

                    Grid::make(2)->schema([

                        Select::make('jenis')
                            ->label('Jenis Transaksi')
                            ->options(UkpKasKecil::jenisLabels())
                            ->default('kredit')
                            ->required(),

                        TextInput::make('nominal')
                            ->label('Nominal (Rp)')
                            ->numeric()
                            ->prefix('Rp')
                            ->minValue(0)
                            ->required(),

                        TextInput::make('keterangan')
                            ->label('Nama / Uraian Pembelanjaan')
                            ->placeholder('cth: Beli obat, biaya transport rujukan, alat kesehatan...')
                            ->required()
                            ->maxLength(255)
                            ->columnSpan(2),

                        FileUpload::make('bukti_kwitansi')
                            ->label('Bukti Kwitansi (Bila Ada)')
                            ->disk('public')
                            ->directory('kesehatan/kas_kecil')
                            ->acceptedFileTypes(['application/pdf', 'image/*'])
                            ->openable()
                            ->downloadable()
                            ->maxSize(5120)
                            ->columnSpan(2),

                        Textarea::make('catatan')
                            ->label('Catatan')
                            ->rows(2)
                            ->columnSpan(2)
                            ->nullable(),

                    ]),

                ]),

        ]);
    }
}