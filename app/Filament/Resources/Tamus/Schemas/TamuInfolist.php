<?php

namespace App\Filament\Resources\Tamus\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use SimpleSoftwareIO\QrCode\Facades\QrCode as QrCodeFacade;

class TamuInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('DATA UTAMA')
                    ->schema([

                        Grid::make(['default' => 1, 'md' => 2])->schema([

                            TextEntry::make('nama_tamu')
                                ->label('Nama Tamu'),

                            TextEntry::make('nomor_hp')
                                ->label('Nomor HP'),

                            TextEntry::make('asal')
                                ->label('Asal (Kota/Instansi)'),

                            TextEntry::make('kategoriTamu.nama')
                                ->label('Kategori Tamu'),

                            TextEntry::make('jenis_kelamin')
                                ->label('Jenis Kelamin'),

                            TextEntry::make('tanggal_kunjungan')
                                ->label('Tanggal Kunjungan')
                                ->date(),

                            TextEntry::make('jam_masuk')
                                ->label('Jam Masuk'),

                            TextEntry::make('jam_keluar')
                                ->label('Jam Keluar'),

                            TextEntry::make('keperluan')
                                ->label('Keperluan')
                                ->columnSpan(2),

                            TextEntry::make('bertemu_dengan')
                                ->label('Bertemu Dengan'),

                        ]),
                    ]),

                Section::make('IDENTITAS')
                    ->schema([

                        Grid::make(['default' => 1, 'md' => 2])->schema([

                            TextEntry::make('jenis_identitas')
                                ->label('Jenis Identitas'),

                            TextEntry::make('nomor_identitas')
                                ->label('Nomor Identitas'),

                        ]),
                    ]),

                Section::make('FOTO PENGUNJUNG')
                    ->icon('heroicon-o-camera')
                    ->schema([
                        ImageEntry::make('foto')
                            ->label('Foto Pengunjung')
                            ->disk('public')
                            ->imageHeight('auto')
                            ->imageWidth('min(100%, 320px)')
                            ->extraImgAttributes(['style' => 'height:auto;max-width:100%;border-radius:0.75rem;object-fit:contain;'])
                            ->placeholder('Belum ada foto pengunjung'),
                    ]),

                Section::make('STATUS MENGINAP')
                    ->schema([

                        Grid::make(['default' => 1, 'md' => 2])->schema([

                            IconEntry::make('status_menginap')
                                ->label('Menginap?')
                                ->boolean(),

                        ]),
                    ]),

                Section::make('INAP')
                    ->schema([

                        Grid::make(['default' => 1, 'md' => 2])->schema([

                            TextEntry::make('kamar_tamu')
                                ->label('Kamar Tamu'),

                            TextEntry::make('tanggal_checkin')
                                ->label('Tanggal Check-in')
                                ->date(),

                            TextEntry::make('tanggal_checkout')
                                ->label('Tanggal Check-out')
                                ->date(),

                            TextEntry::make('lama_menginap')
                                ->label('Lama Menginap (Hari)'),

                            TextEntry::make('kartu_akses')
                                ->label('Kartu Akses'),

                            TextEntry::make('nomor_rfid')
                                ->label('Nomor RFID'),

                            TextEntry::make('qrcode')
                                ->label('QR Code')
                                ->html()
                                ->state(fn ($record) => $record->qrcode
                                    ? QrCodeFacade::format('svg')->size(120)->generate($record->qrcode)
                                    : ''),

                        ]),
                    ]),

                Section::make('STATUS')
                    ->schema([

                        TextEntry::make('status_kunjungan')
                            ->label('Status Kunjungan')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'Menunggu' => 'warning',
                                'Masuk' => 'info',
                                'Menginap' => 'primary',
                                'Keluar' => 'gray',
                                'Selesai' => 'success',
                            }),

                    ]),

                Section::make('CATATAN')
                    ->schema([

                        TextEntry::make('catatan')
                            ->label('Catatan/Pesan'),

                    ]),
            ]);
    }
}
