<?php

namespace App\Filament\Resources\AntrianMakans\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class AntrianMakanInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('DETAIL MAKAN')
                ->schema([

                    Grid::make(2)->schema([

                        TextEntry::make('jadwalMakan.nama')
                            ->label('Jadwal Makan'),

                        TextEntry::make('kategori')
                            ->label('Kategori')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'santri' => 'info',
                                'pengurus' => 'warning',
                                'tamu_umum' => 'success',
                                'tamu_vvip' => 'danger',
                            }),

                        TextEntry::make('nama')
                            ->label('Nama'),

                        TextEntry::make('santri.nama')
                            ->label('Santri'),

                        TextEntry::make('tamu.nama_tamu')
                            ->label('Tamu'),

                        TextEntry::make('qrcode')
                            ->label('QR Code')
                            ->copyable()
                            ->icon(Heroicon::OutlinedQrCode),

                        TextEntry::make('nomor_rfid')
                            ->label('RFID'),

                        TextEntry::make('scanned_at')
                            ->label('Jam Makan')
                            ->dateTime('d M Y H:i'),

                    ]),

                ]),
        ]);
    }
}
