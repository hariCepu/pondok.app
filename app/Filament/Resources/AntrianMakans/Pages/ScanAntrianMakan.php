<?php

namespace App\Filament\Resources\AntrianMakans\Pages;

use App\Filament\Resources\AntrianMakans\AntrianMakanResource;
use App\Models\AntrianMakan;
use App\Models\JadwalMakan;
use App\Models\Santri;
use App\Models\Tamu;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\Page;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;

class ScanAntrianMakan extends Page
{
    protected static string $resource = AntrianMakanResource::class;

    protected static ?string $title = 'Scan Makan — Scan QR / Tap NFC otomatis tampil';

    public ?string $qrcode = '';

    public ?string $rfid = '';

    public ?int $jadwal_makan_id = null;

    public ?string $kategori = null;

    public bool $scanned = false;

    public ?string $scannedNama = '';

    public ?string $scannedKategori = '';

    public int $totalSantri = 0;

    public int $totalPengurus = 0;

    public int $totalTamuUmum = 0;

    public int $totalTamuVvip = 0;

    public function mount(): void
    {
        $active = JadwalMakan::where('is_active', true)
            ->whereTime('jam_mulai', '<=', now())
            ->whereTime('jam_selesai', '>=', now())
            ->first();

        if ($active) {
            $this->jadwal_makan_id = $active->id;
        }

        $this->hitungTotal();
    }

    protected function hitungTotal(): void
    {
        $today = now()->format('Y-m-d');
        $base = AntrianMakan::whereDate('scanned_at', $today);

        if ($this->jadwal_makan_id) {
            $base->where('jadwal_makan_id', $this->jadwal_makan_id);
        }

        $all = $base->get();
        $this->totalSantri = $all->where('kategori', 'santri')->count();
        $this->totalPengurus = $all->where('kategori', 'pengurus')->count();
        $this->totalTamuUmum = $all->where('kategori', 'tamu_umum')->count();
        $this->totalTamuVvip = $all->where('kategori', 'tamu_vvip')->count();
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('Pilih Jadwal')
                    ->schema([

                        Grid::make(2)->schema([

                            Select::make('jadwal_makan_id')
                                ->label('Jadwal Makan')
                                ->options(JadwalMakan::where('is_active', true)->pluck('nama', 'id'))
                                ->live()
                                ->required()
                                ->afterStateUpdated(fn () => $this->hitungTotal()),

                        ]),

                    ]),

                Section::make('Scan QR Code / RFID')
                    ->schema([

                        TextInput::make('qrcode')
                            ->label('QR Code')
                            ->placeholder('Scan atau ketik kode QR...')
                            ->live()
                            ->suffixActions([
                                Action::make('scanQr')
                                    ->icon('heroicon-o-magnifying-glass')
                                    ->label('Scan')
                                    ->action('scanByQrcode'),
                            ]),

                        TextInput::make('rfid')
                            ->label('RFID / NFC')
                            ->placeholder('Tap kartu RFID atau ketik UID...')
                            ->live()
                            ->suffixActions([
                                Action::make('scanRfid')
                                    ->icon('heroicon-o-variable')
                                    ->label('Scan')
                                    ->action('scanByRfid'),
                            ]),

                    ]),

                View::make('scanner-makan'),

                Section::make('Hasil Scan')
                    ->visible(fn () => $this->scanned)
                    ->schema([

                        TextEntry::make('scan_result')
                            ->label('')
                            ->html()
                            ->state(function () {
                                $color = match ($this->scannedKategori) {
                                    'santri' => '#0ea5e9',
                                    'pengurus' => '#f59e0b',
                                    'tamu_umum' => '#22c55e',
                                    'tamu_vvip' => '#ef4444',
                                };

                                return sprintf(
                                    '<div class="text-center py-4">
                                        <div style="font-size:36px;font-weight:800;color:%s">✓</div>
                                        <div style="font-size:20px;font-weight:700">%s</div>
                                        <div style="font-size:14px;color:#666;margin-top:4px">%s</div>
                                    </div>',
                                    $color,
                                    e($this->scannedNama),
                                    e(ucwords(str_replace('_', ' ', $this->scannedKategori)))
                                );
                            }),

                    ]),

                Section::make('Rekap Hari Ini')
                    ->schema([

                        Grid::make(4)->schema([

                            TextEntry::make('totalSantri')
                                ->label('Santri')
                                ->html()
                                ->state(fn () => sprintf(
                                    '<div style="text-align:center"><div style="font-size:32px;font-weight:800;color:#0ea5e9">%d</div><div style="font-size:12px;color:#666">Santri</div></div>',
                                    $this->totalSantri
                                )),

                            TextEntry::make('totalPengurus')
                                ->label('Pengurus')
                                ->html()
                                ->state(fn () => sprintf(
                                    '<div style="text-align:center"><div style="font-size:32px;font-weight:800;color:#f59e0b">%d</div><div style="font-size:12px;color:#666">Pengurus</div></div>',
                                    $this->totalPengurus
                                )),

                            TextEntry::make('totalTamuUmum')
                                ->label('Tamu Umum')
                                ->html()
                                ->state(fn () => sprintf(
                                    '<div style="text-align:center"><div style="font-size:32px;font-weight:800;color:#22c55e">%d</div><div style="font-size:12px;color:#666">Tamu Umum</div></div>',
                                    $this->totalTamuUmum
                                )),

                            TextEntry::make('totalTamuVvip')
                                ->label('Tamu VVIP')
                                ->html()
                                ->state(fn () => sprintf(
                                    '<div style="text-align:center"><div style="font-size:32px;font-weight:800;color:#ef4444">%d</div><div style="font-size:12px;color:#666">Tamu VVIP</div></div>',
                                    $this->totalTamuVvip
                                )),

                        ]),

                    ]),

            ]);
    }

    public function scanByQrcode(): void
    {
        $this->resetScan();
        $code = trim($this->qrcode);
        if (! $code) {
            Notification::make()->title('Masukkan QR Code')->warning()->send();

            return;
        }
        $this->prosesScan($code);
    }

    public function scanByRfid(): void
    {
        $this->resetScan();
        $uid = trim($this->rfid);
        if (! $uid) {
            Notification::make()->title('Masukkan RFID UID')->warning()->send();

            return;
        }
        $this->prosesScan($uid);
    }

    protected function resetScan(): void
    {
        $this->scanned = false;
        $this->scannedNama = '';
        $this->scannedKategori = '';
    }

    protected function prosesScan(string $value): void
    {
        if (! $this->jadwal_makan_id) {
            Notification::make()->title('Pilih jadwal makan terlebih dahulu')->warning()->send();

            return;
        }

        $jadwal = JadwalMakan::find($this->jadwal_makan_id);
        if (! $jadwal || ! $jadwal->is_active) {
            Notification::make()->title('Jadwal tidak aktif')->warning()->send();

            return;
        }

        $santri = Santri::where(function ($q) use ($value) {
            $q->where('qrcode', $value)->orWhere('rfid', $value);
        })->where('aktif', true)->first();

        if ($santri) {
            $this->kategori = 'santri';
            $this->scannedNama = $santri->nama;
            $this->simpan($santri->id, null, $santri->nama, $santri->qrcode, $santri->rfid);

            return;
        }

        $tamu = Tamu::where(function ($q) use ($value) {
            $q->where('qrcode', $value)->orWhere('nomor_rfid', $value);
        })->first();

        if ($tamu) {
            $isVvip = $tamu->kategoriTamu && stripos($tamu->kategoriTamu->nama, 'vip') !== false;
            $this->kategori = $isVvip ? 'tamu_vvip' : 'tamu_umum';
            $this->scannedNama = $tamu->nama_tamu;
            $this->simpan(null, $tamu->id, $tamu->nama_tamu, $tamu->qrcode, $tamu->nomor_rfid);

            return;
        }

        Notification::make()->title('QR/RFID tidak ditemukan')->danger()->send();
    }

    protected function simpan(?int $santriId, ?int $tamuId, string $nama, ?string $qrcode, ?string $rfid): void
    {
        $exists = AntrianMakan::where('jadwal_makan_id', $this->jadwal_makan_id)
            ->whereDate('scanned_at', now()->format('Y-m-d'))
            ->where(function ($q) use ($santriId, $tamuId) {
                if ($santriId) {
                    $q->orWhere('santri_id', $santriId);
                }
                if ($tamuId) {
                    $q->orWhere('tamu_id', $tamuId);
                }
            })
            ->exists();

        if ($exists) {
            Notification::make()->title("$nama sudah tercatat makan")->warning()->send();
            $this->scanned = true;
            $this->scannedKategori = $this->kategori;

            return;
        }

        AntrianMakan::create([
            'jadwal_makan_id' => $this->jadwal_makan_id,
            'kategori' => $this->kategori,
            'santri_id' => $santriId,
            'tamu_id' => $tamuId,
            'nama' => $nama,
            'qrcode' => $qrcode,
            'nomor_rfid' => $rfid,
            'scanned_at' => now(),
        ]);

        $this->scanned = true;
        $this->scannedKategori = $this->kategori;
        $this->hitungTotal();

        Notification::make()
            ->title("$nama — tercatat makan")
            ->success()
            ->send();
    }
}
