<?php

namespace App\Filament\Pages;

use App\Models\Pelanggaran;
use App\Models\Pembinaan;
use App\Models\PresensiKegiatan;
use App\Models\Santri;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Pages\Page;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class MonitoringSantri extends Page
{
    protected static ?string $title = 'Monitoring Santri';

    protected static string|\UnitEnum|null $navigationGroup = 'Monitoring Kegiatan';

    protected static string|BackedEnum|null $navigationIcon =
        Heroicon::OutlinedEye;

    protected static ?string $navigationLabel = 'MONITORING SANTRI';

    protected static ?int $navigationSort = 1;

    protected static bool $shouldRegisterNavigation = true;

    protected string $view = 'filament-panels::pages.page';

    public ?int $santri_id = null;

    public ?string $tanggal = null;

    public function mount(): void
    {
        $this->tanggal = now()->format('Y-m-d');
    }

    public function updatedSantriId(): void
    {
        // no-op: blade re-renders otomatis via Livewire
    }

    public function getData(): array
    {
        $tanggal = $this->tanggal ?? now()->format('Y-m-d');

        $santri = null;
        $presensi = collect();
        $pelanggaran = collect();
        $pembinaan = collect();
        $ringkasan = [
            'hadir' => 0,
            'terlambat' => 0,
            'izin' => 0,
            'sakit' => 0,
            'tidak_hadir' => 0,
            'pelanggaran' => 0,
            'pembinaan_belum' => 0,
            'total_poin' => 0,
        ];

        if ($this->santri_id) {
            $santri = Santri::with(['status', 'pelajar', 'kamarSantri'])
                ->find($this->santri_id);

            $presensi = PresensiKegiatan::with(['jadwalKegiatan.kegiatan', 'kegiatan'])
                ->where('santri_id', $this->santri_id)
                ->where('tanggal', $tanggal)
                ->orderBy('jam_presensi')
                ->get();

            $ringkasan['hadir'] = $presensi->where('status', 'hadir')->count();
            $ringkasan['terlambat'] = $presensi->where('status', 'terlambat')->count();
            $ringkasan['izin'] = $presensi->where('status', 'izin')->count();
            $ringkasan['sakit'] = $presensi->where('status', 'sakit')->count();
            $ringkasan['tidak_hadir'] = $presensi->where('status', 'tidak_hadir')->count();

            $pelanggaran = Pelanggaran::with('jenisPelanggaran')
                ->where('santri_id', $this->santri_id)
                ->where('tanggal', $tanggal)
                ->orderBy('tanggal')
                ->get();

            $ringkasan['pelanggaran'] = $pelanggaran->count();
            $ringkasan['total_poin'] = $pelanggaran->sum(fn ($p) => $p->jenisPelanggaran?->poin ?? 0);

            $pembinaan = Pembinaan::with('pelanggaran', 'aturanKafarah', 'pembina')
                ->where('santri_id', $this->santri_id)
                ->where('tanggal', $tanggal)
                ->orderBy('tanggal')
                ->get();

            $ringkasan['pembinaan_belum'] = Pembinaan::where('santri_id', $this->santri_id)
                ->whereIn('status', ['belum_dilaksanakan', 'proses'])
                ->count();

            // Gabungkan semua aktivitas dalam satu timeline
            $timeline = collect();

            foreach ($presensi as $p) {
                $timeline->push([
                    'jam' => $p->jam_presensi,
                    'tipe' => 'presensi',
                    'judul' => $p->jadwalKegiatan?->kegiatan?->nama ?? $p->kegiatan?->nama ?? 'Kegiatan',
                    'label' => $p->status_label,
                    'warna' => $this->warnaStatus($p->status),
                    'detail' => $p->getStatusLabelAttribute().
                        ($p->metode_label !== 'Manual' ? " • {$p->getMetodeLabelAttribute()}" : ''),
                ]);
            }

            foreach ($pelanggaran as $pl) {
                $timeline->push([
                    'jam' => null,
                    'tipe' => 'pelanggaran',
                    'judul' => $pl->jenisPelanggaran?->nama ?? 'Pelanggaran',
                    'label' => $pl->jenisPelanggaran?->poin ? "{$pl->jenisPelanggaran->poin} poin" : 'Pelanggaran',
                    'warna' => 'danger',
                    'detail' => $pl->keterangan ?? '',
                ]);
            }

            foreach ($pembinaan as $pb) {
                $timeline->push([
                    'jam' => null,
                    'tipe' => 'pembinaan',
                    'judul' => $pb->aturanKafarah?->bentuk_pembinaan ?? 'Pembinaan',
                    'label' => $pb->status_label,
                    'warna' => $this->warnaStatusPembinaan($pb->status),
                    'detail' => $pb->pembina?->nama ? "Pembina: {$pb->pembina->nama}" : '',
                ]);
            }

            $timeline = $timeline
                ->sortBy(fn ($t) => $t['jam'] ?? '00:00')
                ->values();
        }

        return [
            'santri' => $santri,
            'presensi' => $presensi,
            'pelanggaran' => $pelanggaran,
            'pembinaan' => $pembinaan,
            'ringkasan' => $ringkasan,
            'timeline' => $timeline ?? collect(),
            'tanggal' => $tanggal,
        ];
    }

    protected function warnaStatus(string $status): string
    {
        return match ($status) {
            'hadir' => 'emerald',
            'terlambat' => 'amber',
            'izin' => 'sky',
            'sakit' => 'rose',
            'tidak_hadir' => 'gray',
            default => 'gray',
        };
    }

    protected function warnaStatusPembinaan(string $status): string
    {
        return match ($status) {
            'belum_dilaksanakan' => 'amber',
            'proses' => 'sky',
            'selesai' => 'emerald',
            'dibatalkan' => 'gray',
            default => 'gray',
        };
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('PILIH SANTRI & TANGGAL')
                    ->schema([

                        Grid::make(2)->schema([

                            Select::make('santri_id')
                                ->label('Santri')
                                ->live()
                                ->searchable()
                                ->options(
                                    Santri::query()
                                        ->orderBy('nama')
                                        ->get()
                                        ->mapWithKeys(fn ($s) => [$s->id => "{$s->nama} ({$s->nis})"]
                                        )
                                ),

                            DatePicker::make('tanggal')
                                ->label('Tanggal')
                                ->live()
                                ->default(now()->format('Y-m-d')),
                        ]),

                    ]),

                View::make('filament.pages.monitoring-santri-data')
                    ->viewData([
                        'data' => $this->getData(),
                    ]),

            ]);
    }

    public static function canAccess(): bool
    {
        return MenuAccess::can(static::class);
    }
}
