<?php

namespace App\Filament\Resources\Pembinaans\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PembinaanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('DATA PEMBINAAN')
                ->icon('heroicon-o-heart')
                ->collapsible()
                ->schema([

                    Grid::make(2)->schema([

                        Select::make('santri_id')
                            ->label('Santri')
                            ->relationship('santri', 'nama')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->getOptionLabelFromRecordUsing(
                                fn ($record) => ($record->nama ?? '').' ('.($record->nis ?? '-').')'
                            ),

                        Select::make('pelanggaran_id')
                            ->label('Pelanggaran')
                            ->relationship('pelanggaran', 'id')
                            ->searchable()
                            ->preload()
                            ->getOptionLabelFromRecordUsing(
                                fn ($record) => ($record->santri->nama ?? '').' — '.
                                    ($record->jenisPelanggaran->nama ?? 'Pelanggaran').
                                    ' ('.$record->tanggal->format('d M Y').')'
                            ),

                        Select::make('aturan_kafarah_id')
                            ->label('Aturan Kafarah / Pembinaan')
                            ->relationship('aturanKafarah', 'id')
                            ->searchable()
                            ->preload()
                            ->getOptionLabelFromRecordUsing(
                                fn ($record) => ($record->jenisPelanggaran->nama ?? 'Pelanggaran').' — '.
                                    ($record->bentuk_pembinaan ?? $record->konsekuensi ?? '-')
                            ),

                        Select::make('pembina_id')
                            ->label('Pembina')
                            ->relationship('pembina', 'nama')
                            ->searchable()
                            ->preload(),

                        DatePicker::make('tanggal')
                            ->label('Tanggal')
                            ->default(now())
                            ->required(),

                        Select::make('status')
                            ->label('Status')
                            ->options([
                                'belum_dilaksanakan' => 'Belum Dilaksanakan',
                                'proses' => 'Proses',
                                'selesai' => 'Selesai',
                                'dibatalkan' => 'Dibatalkan',
                            ])
                            ->default('belum_dilaksanakan')
                            ->required()
                            ->columnSpan(2),

                    ]),

                ]),

            Section::make('VERIFIKASI & CATATAN')
                ->icon('heroicon-o-check-badge')
                ->collapsible()
                ->schema([

                    Toggle::make('verifikasi')
                        ->label('Terverifikasi')
                        ->default(false),

                    Textarea::make('catatan')
                        ->label('Catatan')
                        ->rows(3)
                        ->columnSpanFull(),

                ]),

        ]);
    }
}
