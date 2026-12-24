<?php

namespace App\Filament\Resources\TamuRombongans\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Html;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use SimpleSoftwareIO\QrCode\Facades\QrCode as QrCodeFacade;

class TamuRombonganInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('DATA ROMBONGAN')
                    ->schema([

                        Grid::make(['default' => 1, 'md' => 3])->schema([

                            TextEntry::make('nama_rombongan')
                                ->label('Nama Rombongan')
                                ->columnSpan(2),

                            TextEntry::make('ketua_rombongan')
                                ->label('Ketua Rombongan'),

                            TextEntry::make('nomor_hp_ketua')
                                ->label('Nomor HP Ketua'),

                            TextEntry::make('asal')
                                ->label('Asal'),

                            TextEntry::make('jumlah_tamu')
                                ->label('Jumlah Tamu'),

                            TextEntry::make('jumlah_laki_dewasa')
                                ->label('Laki-laki Dewasa'),

                            TextEntry::make('jumlah_wanita_dewasa')
                                ->label('Wanita Dewasa'),

                            TextEntry::make('jumlah_anak_anak')
                                ->label('Anak-anak / Balita'),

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

                Section::make('QR CODE ANGGOTA')
                    ->schema([
                        Html::make(fn ($record) => self::renderQrCodes($record)),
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
                    ->visible(fn ($record): bool => $record->status_menginap)
                    ->schema([

                        Grid::make(['default' => 1, 'md' => 2])->schema([

                            TextEntry::make('kamar.nama_kamar')
                                ->label('Kamar'),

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

                        ]),
                    ]),

                Section::make('KENDARAAN')
                    ->schema([

                        Grid::make(['default' => 1, 'md' => 3])->schema([

                            TextEntry::make('jumlah_bus')
                                ->label('Jumlah Bus'),

                            TextEntry::make('jumlah_mobil')
                                ->label('Jumlah Mobil'),

                            TextEntry::make('nomor_polisi')
                                ->label('Nomor Polisi'),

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
                                'Selesai' => 'success',
                            }),

                    ]),

                Section::make('CATATAN')
                    ->schema([

                        TextEntry::make('catatan')
                            ->label('Catatan'),

                    ]),
            ]);
    }

    protected static function renderQrCodes($record): string
    {
        $qrcodes = is_array($record->kode_qrcodes) ? $record->kode_qrcodes : [];

        if (empty($qrcodes)) {
            return '<p class="text-gray-400">Belum ada QR Code</p>';
        }

        $html = '<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 12px;">';

        foreach ($qrcodes as $i => $code) {
            $qr = QrCodeFacade::format('svg')->size(150)->generate($code);
            $html .= '<div style="text-align: center; padding: 8px; border: 1px solid #e5e7eb; border-radius: 8px; background: #fff;">';
            $html .= '<div style="font-size: 12px; font-weight: 600; color: #374151; margin-bottom: 4px;">Anggota #'.($i + 1).'</div>';
            $html .= $qr;
            $html .= '<div style="font-size: 10px; color: #9ca3af; margin-top: 4px; word-break: break-all;">'.$code.'</div>';
            $html .= '</div>';
        }

        $html .= '</div>';

        return $html;
    }
}
