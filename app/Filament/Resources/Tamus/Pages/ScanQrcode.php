<?php

namespace App\Filament\Resources\Tamus\Pages;

use App\Filament\Resources\Tamus\TamuResource;
use App\Models\Qrcode;
use App\Models\Tamu;
use App\Models\TamuRombongan;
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

    public ?TamuRombongan $scannedRombongan = null;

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
                                        if ($this->scannedRombongan) {
                                            return '<span style="display:inline-block;padding:2px 8px;border-radius:4px;background:#dcfce7;color:#166534;font-size:12px;font-weight:700">VALID — ANGGOTA ROMBONGAN</span>';
                                        }

                                        if ($this->scannedTamu) {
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

                                        if (! $this->scannedQrcode) {
                                            return '<span style="display:inline-block;padding:2px 8px;border-radius:4px;background:#fee2e2;color:#991b1b;font-size:12px;font-weight:700">TIDAK DIKENAL</span>';
                                        }

                                        return '<span class="text-success font-bold">TERSEDIA</span>';
                                    }),

                                TextEntry::make('tamu_info')
                                    ->label('Informasi Tamu')
                                    ->html()
                                    ->state(function () {
                                        if ($this->scannedRombongan) {
                                            $r = $this->scannedRombongan;
                                            $statusColor = match ($r->status_kunjungan) {
                                                'Menunggu' => '#f59e0b',
                                                'Masuk' => '#06b6d4',
                                                'Menginap' => '#6366f1',
                                                'Keluar', 'Selesai' => '#6b7280',
                                                default => '#9ca3af',
                                            };

                                            return sprintf(
                                                '<div class="space-y-1">
                                                    <div class="text-lg font-bold">%s</div>
                                                    <table class="table-auto text-sm">
                                                        <tr><td class="pr-3 text-gray-500">Jenis</td><td>Anggota Rombongan</td></tr>
                                                        <tr><td class="pr-3 text-gray-500">Ketua</td><td>%s</td></tr>
                                                        <tr><td class="pr-3 text-gray-500">Asal</td><td>%s</td></tr>
                                                        <tr><td class="pr-3 text-gray-500">Jumlah Anggota</td><td>%s orang</td></tr>
                                                        <tr><td class="pr-3 text-gray-500">Status</td><td><span style="background:%s;color:white;padding:2px 8px;border-radius:4px;font-size:12px">%s</span></td></tr>
                                                        <tr><td class="pr-3 text-gray-500">QR Anggota</td><td>%s</td></tr>
                                                    </table>
                                                </div>',
                                                e($r->nama_rombongan ?: '-'),
                                                e($r->ketua_rombongan ?: '-'),
                                                e($r->asal ?: '-'),
                                                e((string) ($r->jumlah_tamu ?: 1)),
                                                $statusColor,
                                                e($r->status_kunjungan ?: 'Menunggu'),
                                                e($this->qrcode)
                                            );
                                        }

                                        if (! $this->scannedTamu) {
                                            if (! $this->scannedQrcode) {
                                                return '<p style="color:#dc2626;font-weight:600">QR tidak dikenal atau tidak valid.</p>';
                                            }

                                            return '<p class="text-gray-500">QR Code tersedia, belum ada tamu.</p>';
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
                                            $this->formatJam($t->jam_masuk),
                                            $this->formatJam($t->jam_keluar)
                                        );
                                    }),

                            ]),

                    ]),

            ]);
    }

    public function scanQrcode(?string $code = null): void
    {
        $code = trim((string) ($code ?? $this->qrcode));
        $this->qrcode = $code;

        $this->scanned = false;
        $this->scannedTamu = null;
        $this->scannedQrcode = null;
        $this->scannedRombongan = null;

        if ($code === '') {
            $this->dispatch('scan-error');
            $this->dispatchScanResult('error', 'QR Code kosong. Silakan scan ulang.');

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
            $rombongan = $this->findRombonganByQr($code);

            if ($rombongan) {
                $this->scannedRombongan = $rombongan;
                $this->scanned = true;

                Notification::make()
                    ->title('QR anggota rombongan valid')
                    ->body($rombongan->nama_rombongan.' • Ketua: '.($rombongan->ketua_rombongan ?: '-'))
                    ->success()
                    ->send();

                $this->dispatchScanResult('success', 'QR anggota rombongan valid: '.$rombongan->nama_rombongan);

                return;
            }

            if (! $this->scannedQrcode) {
                $message = 'QR tidak dikenal atau tidak valid.';
                $this->scanned = true;

                Notification::make()
                    ->title($message)
                    ->warning()
                    ->send();

                $this->dispatchScanResult('error', $message);

                return;
            }

            $this->scanned = true;

            Notification::make()
                ->title('QR Code tersedia, belum ada tamu')
                ->warning()
                ->send();

            $this->dispatchScanResult('error', 'QR Code tersedia, belum ada tamu.');

            return;
        }

        $status = $this->scannedTamu->status_kunjungan;

        if (in_array($status, ['Menunggu'], true)) {
            $this->scannedTamu->update([
                'status_kunjungan' => 'Masuk',
                'jam_masuk' => now(),
                'tanggal_kunjungan' => now(),
            ]);

            $message = "{$this->scannedTamu->nama_tamu} — Check In berhasil";

            Notification::make()
                ->title($message)
                ->success()
                ->send();

            $this->dispatchScanResult('success', $message);
        } elseif (in_array($status, ['Masuk', 'Menginap'], true)) {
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

            $message = "{$this->scannedTamu->nama_tamu} — Check Out berhasil. QR Code siap dipakai lagi";

            Notification::make()
                ->title($message)
                ->success()
                ->send();

            $this->dispatchScanResult('success', $message);
        } elseif (in_array($status, ['Keluar', 'Selesai'], true)) {
            $message = "{$this->scannedTamu->nama_tamu} — Sudah Check Out sebelumnya";

            Notification::make()
                ->title($message)
                ->info()
                ->send();

            $this->dispatchScanResult('info', $message);
        } else {
            $message = "{$this->scannedTamu->nama_tamu} — Status kunjungan: {$status}";

            Notification::make()
                ->title($message)
                ->info()
                ->send();

            $this->dispatchScanResult('info', $message);
        }

        $this->scanned = true;
    }

    protected function findRombonganByQr(string $code): ?TamuRombongan
    {
        return TamuRombongan::query()
            ->whereNotNull('kode_qrcodes')
            ->get()
            ->first(fn (TamuRombongan $rombongan): bool => in_array($code, (array) ($rombongan->kode_qrcodes ?? []), true));
    }

    protected function dispatchScanResult(string $status, string $message): void
    {
        $this->dispatch('qr-scan-result', status: $status, message: $message);
    }

    protected function formatJam(mixed $value): string
    {
        if (blank($value)) {
            return '-';
        }

        try {
            return Carbon::parse((string) $value)->format('H:i');
        } catch (\Throwable) {
            return substr((string) $value, 0, 5);
        }
    }
}
