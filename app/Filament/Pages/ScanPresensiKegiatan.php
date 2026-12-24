<?php

namespace App\Filament\Pages;

use App\Models\PresensiKegiatan;
use App\Models\Santri;
use App\Services\PresensiKegiatanScanner;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class ScanPresensiKegiatan extends Page
{
    protected static ?string $title = 'Scan Presensi Kegiatan';

    protected static string|\UnitEnum|null $navigationGroup = 'Monitoring Kegiatan';

    protected static string|BackedEnum|null $navigationIcon =
        Heroicon::OutlinedQrCode;

    protected static ?string $navigationLabel = 'SCAN KEGIATAN';

    protected static ?int $navigationSort = 2;

    protected static bool $shouldRegisterNavigation = true;

    protected string $view = 'filament-panels::pages.page';

    public ?string $kode = null;

    public ?array $hasil = null;

    public array $riwayat = [];

    public function mount(): void
    {
        $this->refreshRiwayat();
    }

    public function scan(?string $kode = null): void
    {
        $kode = trim($kode ?? $this->kode ?? '');

        if ($kode === '') {
            Notification::make()
                ->title('Kode kosong')
                ->body('Masukkan / scan QR atau RFID santri terlebih dahulu.')
                ->warning()
                ->send();

            return;
        }

        $santri = Santri::where(function ($q) use ($kode) {
            $q->where('rfid', $kode)->orWhere('qrcode', $kode);
        })
            ->where('aktif', true)
            ->first();

        if (! $santri) {
            $this->hasil = null;
            Notification::make()
                ->title('Kode tidak terdaftar')
                ->body("Tidak ditemukan santri aktif dengan kode '{$kode}'.")
                ->danger()
                ->send();

            return;
        }

        $result = (new PresensiKegiatanScanner)
            ->record($santri, now(), $this->deteksiMetode($kode, $santri));

        $statusWarna = $result['success'] ? 'success' : 'warning';
        $statusJudul = $result['success'] ? 'Presensi tercatat' : 'Belum tercatat';

        $this->hasil = [
            'success' => $result['success'],
            'message' => $result['message'],
            'santri_nama' => $santri->nama,
            'santri_nis' => $santri->nis,
            'santri_id' => $santri->id,
            'status' => $result['presensi']->status ?? null,
            'status_label' => $result['presensi']->status_label ?? null,
            'kegiatan' => optional($result['presensi']->kegiatan ?? null)->nama ?? null,
            'jam_presensi' => $result['presensi']->jam_presensi ?? null,
        ];

        Notification::make()
            ->title($result['success']
                ? "✓ {$santri->nama} — {$result['presensi']->status_label}"
                : $statusJudul)
            ->body($result['message'].($result['success'] ?
                (optional($result['presensi']->kegiatan)?->nama ? " • {$result['presensi']->kegiatan->nama}" : '')
                : ''))
            ->color($statusWarna)
            ->send();

        if ($result['success']) {
            $this->kode = null;
            $this->refreshRiwayat();
        }
    }

    protected function deteksiMetode(string $kode, Santri $santri): string
    {
        if ($santri->rfid !== null && $kode === (string) $santri->rfid) {
            return 'rfid';
        }

        return 'qrcode';
    }

    protected function refreshRiwayat(): void
    {
        $this->riwayat = PresensiKegiatan::with(['kegiatan'])
            ->orderByDesc('tanggal')
            ->orderByDesc('jam_presensi')
            ->limit(5)
            ->get()
            ->map(fn ($p) => [
                'nama' => optional($p->santri)->nama,
                'nis' => optional($p->santri)->nis,
                'kegiatan' => $p->kegiatan?->nama ?? 'Kegiatan',
                'tanggal' => $p->tanggal->format('Y-m-d'),
                'jam' => $p->jam_presensi,
                'status' => $p->status,
                'status_label' => $p->status_label,
                'metode' => $p->metode_label,
            ])
            ->values()
            ->all();
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('SCAN KARTU / BARCODE SANTRI')
                ->icon('heroicon-o-qr-code')
                ->description('Otomatis menentukan kegiatan aktif dari hari & jam sekarang.')
                ->schema([

                    Grid::make(1)->schema([

                        View::make('filament.pages.scan-presensi-kegiatan-input')
                            ->viewData([
                                'hasil' => $this->hasil,
                            ]),

                    ]),

                ]),

            Section::make('RIWAYAT PRESENSI TERBARU')
                ->icon('heroicon-o-clock')
                ->schema([

                    View::make('filament.pages.scan-presensi-kegiatan-preview')
                        ->viewData([
                            'riwayat' => $this->riwayat,
                        ]),

                ]),

        ]);
    }

    public static function canAccess(): bool
    {
        return MenuAccess::can(static::class);
    }
}
