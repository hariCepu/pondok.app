<?php

namespace App\Filament\Resources\Tamus\Pages;

use App\Filament\Resources\Tamus\TamuResource;
use App\Models\Qrcode;
use App\Models\Tamu;
use BackedEnum;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\Page;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;
use SimpleSoftwareIO\QrCode\Facades\QrCode as QrCodeFacade;
use UnitEnum;

class ScanQrcode extends Page
{
    protected static string $resource = TamuResource::class;

    protected static ?string $title = 'Scan QR Code';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-qr-code';

    protected static ?string $navigationLabel = 'Scan QR Code';

    protected static string|UnitEnum|null $navigationGroup = 'PENGUNJUNG';

    protected static ?int $navigationSort = 5;

    public ?string $qrcode = '';

    public ?Tamu $scannedTamu = null;

    public ?Qrcode $scannedQrcode = null;

    public bool $scanned = false;

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('Scan QR Code')
                    ->schema([

                        TextInput::make('qrcode')
                            ->label('Masukkan QR Code')
                            ->placeholder('Scan atau ketik kode QR...')
                            ->live()
                            ->suffixActions([
                                Action::make('scan')
                                    ->icon('heroicon-o-magnifying-glass')
                                    ->label('Cari')
                                    ->action('scanQrcode'),
                            ]),

                    ]),

                View::make('scanner'),

                Section::make('Hasil Scan')
                    ->visible(fn () => $this->scanned)
                    ->schema([

                        Grid::make(['default' => 1, 'md' => 3])
                            ->schema([

                                TextEntry::make('qrcode_image')
                                    ->label('Preview')
                                    ->html()
                                    ->state(fn () => $this->qrcode
                                        ? QrCodeFacade::format('svg')->size(150)->generate($this->qrcode)
                                        : ''),

                                TextEntry::make('qrcode_status')
                                    ->label('Status QR Code')
                                    ->html()
                                    ->state(function () {
                                        if (! $this->scannedQrcode) {
                                            return '<span class="text-gray-400">Tidak ditemukan</span>';
                                        }
                                        if ($this->scannedTamu) {
                                            $badge = match ($this->scannedTamu->status_kunjungan) {
                                                'Masuk' => 'bg-info',
                                                'Menginap' => 'bg-primary',
                                                'Keluar', 'Selesai' => 'bg-gray-500',
                                                default => 'bg-warning',
                                            };

                                            return sprintf(
                                                '<span class="px-2 py-1 rounded text-white text-sm %s">%s</span>',
                                                match ($this->scannedTamu->status_kunjungan) {
                                                    'Menunggu' => 'bg-warning',
                                                    'Masuk' => 'bg-info',
                                                    'Menginap' => 'bg-primary',
                                                    'Keluar', 'Selesai' => 'bg-gray-500',
                                                    default => 'bg-gray-400',
                                                },
                                                e($this->scannedTamu->status_kunjungan)
                                            );
                                        }

                                        return '<span class="text-success font-bold">TERSEDIA</span>';
                                    }),

                                TextEntry::make('tamu_info')
                                    ->label('Informasi Tamu')
                                    ->html()
                                    ->state(function () {
                                        if (! $this->scannedTamu) {
                                            return '<p class="text-gray-400">Belum ada tamu</p>';
                                        }
                                        $t = $this->scannedTamu;
                                        $color = match ($t->status_kunjungan) {
                                            'Menunggu' => '#f59e0b',
                                            'Masuk' => '#06b6d4',
                                            'Menginap' => '#6366f1',
                                            'Keluar' => '#6b7280',
                                            'Selesai' => '#22c55e',
                                            default => '#9ca3af',
                                        };

                                        return sprintf(
                                            '<div class="space-y-1">
                                                <div class="text-lg font-bold">%s</div>
                                                <table class="table-auto text-sm">
                                                    <tr><td class="pr-3 text-gray-500">No. HP</td><td>%s</td></tr>
                                                    <tr><td class="pr-3 text-gray-500">Asal</td><td>%s</td></tr>
                                                    <tr><td class="pr-3 text-gray-500">Keperluan</td><td>%s</td></tr>
                                                    <tr><td class="pr-3 text-gray-500">Status</td><td><span style="background:%s;color:white;padding:2px 8px;border-radius:4px;font-size:12px">%s</span></td></tr>
                                                    <tr><td class="pr-3 text-gray-500">Tanggal</td><td>%s</td></tr>
                                                    <tr><td class="pr-3 text-gray-500">Jam Masuk</td><td>%s</td></tr>
                                                    <tr><td class="pr-3 text-gray-500">Jam Keluar</td><td>%s</td></tr>
                                                </table>
                                            </div>',
                                            e($t->nama_tamu),
                                            e($t->nomor_hp ?: '-'),
                                            e($t->asal ?: '-'),
                                            e($t->keperluan ?: '-'),
                                            $color,
                                            e($t->status_kunjungan),
                                            $t->tanggal_kunjungan ? ($t->tanggal_kunjungan instanceof Carbon ? $t->tanggal_kunjungan->format('d M Y') : $t->tanggal_kunjungan) : '-',
                                            $t->jam_masuk ? substr($t->jam_masuk, 0, 5) : '-',
                                            $t->jam_keluar ? substr($t->jam_keluar, 0, 5) : '-'
                                        );
                                    }),

                            ]),

                    ]),

            ]);
    }

    public function scanQrcode(): void
    {
        $code = $this->qrcode;

        $this->scanned = false;
        $this->scannedTamu = null;
        $this->scannedQrcode = null;

        if (! $code) {
            $this->dispatch('scan-error');

            return;
        }

        $this->scannedQrcode = Qrcode::where('code', $code)->first();

        if (! $this->scannedQrcode) {
            $tamu = Tamu::where('qrcode', $code)->first();
            if ($tamu) {
                $this->scannedTamu = $tamu;
                $this->scannedQrcode = $tamu->qrcodes()->first();
            }
        } elseif ($this->scannedQrcode->tamu_id) {
            $this->scannedTamu = $this->scannedQrcode->tamu;
        }

        if (! $this->scannedTamu) {
            Notification::make()
                ->title('QR Code tersedia, belum ada tamu')
                ->warning()
                ->send();
            $this->scanned = true;

            return;
        }

        $status = $this->scannedTamu->status_kunjungan;

        if (in_array($status, ['Menunggu'])) {
            $this->scannedTamu->update([
                'status_kunjungan' => 'Masuk',
                'jam_masuk' => now(),
                'tanggal_kunjungan' => now(),
            ]);
            Notification::make()
                ->title("{$this->scannedTamu->nama_tamu} — Check In berhasil")
                ->success()
                ->send();
        } elseif (in_array($status, ['Masuk', 'Menginap'])) {
            $this->scannedTamu->update([
                'status_kunjungan' => 'Keluar',
                'tanggal_checkout' => now(),
                'jam_keluar' => now(),
            ]);
            if ($this->scannedQrcode) {
                $this->scannedQrcode->update([
                    'tamu_id' => null,
                    'status' => 'aktif',
                ]);
            }
            Notification::make()
                ->title("{$this->scannedTamu->nama_tamu} — Check Out berhasil. QR Code siap dipakai lagi")
                ->success()
                ->send();
        } elseif (in_array($status, ['Keluar', 'Selesai'])) {
            Notification::make()
                ->title("{$this->scannedTamu->nama_tamu} — Sudah Check Out sebelumnya")
                ->info()
                ->send();
        }

        $this->scanned = true;
    }
}
