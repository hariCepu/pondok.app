<?php

namespace App\Filament\Resources\BjsKasKecils\Schemas;

use App\Models\BjsKasKecil;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class BjsKasKecilForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('KAS KECIL BENGKEL & SOPIR')
                ->icon('heroicon-o-banknotes')
                ->collapsible()
                ->description('Setiap pemasukan / pengeluaran diisi sebagai satu baris transaksi tersendiri. Saldo dihitung otomatis per baris.')
                ->schema([

                    Grid::make(2)->schema([

                        DatePicker::make('tanggal')
                            ->label('Tanggal')
                            ->default(now())
                            ->required(),

                        Select::make('jenis')
                            ->label('Jenis Transaksi')
                            ->options(BjsKasKecil::jenisLabels())
                            ->default('kredit')
                            ->required(),

                    ]),

                    Grid::make(2)->schema([

                        TextInput::make('nominal')
                            ->label('Nominal (Rp)')
                            ->numeric()
                            ->prefix('Rp')
                            ->minValue(0)
                            ->required(),

                        TextInput::make('keterangan')
                            ->label('Nama / Uraian Pembelanjaan')
                            ->placeholder('cth: Beli oli & filter, suku cadang, biaya cuci, bensin kegiatan, biaya perbaikan bengkel luar...')
                            ->required()
                            ->maxLength(255),

                    ]),

                    Grid::make(2)->schema([

                        FileUpload::make('bukti_kwitansi')
                            ->label('Bukti Kwitansi (Bila Ada)')
                            ->disk('public')
                            ->directory('bengkel/kas_kecil')
                            ->acceptedFileTypes(['application/pdf', 'image/*'])
                            ->openable()
                            ->downloadable()
                            ->maxSize(5120),

                        Textarea::make('catatan')
                            ->label('Catatan')
                            ->rows(3)
                            ->nullable(),

                    ]),

                ]),

        ]);
    }
}