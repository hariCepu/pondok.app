<?php

namespace App\Filament\Resources\TamuRombongans\Pages;

use App\Filament\Resources\TamuRombongans\TamuRombonganResource;
use App\Filament\Resources\Tamus\TamuResource;
use App\Models\Tamu;
use App\Models\TamuRombongan;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\View as SchemaView;
use Filament\Schemas\Schema;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Url;
use SimpleSoftwareIO\QrCode\Facades\QrCode as QrCodeFacade;

class ListTamuRombongans extends ListRecords
{
    protected static string $resource = TamuRombonganResource::class;

    protected static ?string $title = 'PENERIMAAN TAMU';

    #[Url(as: 'jenis')]
    public string $jenisFilter = 'semua';

    #[Url(as: 'instansi')]
    public string $instansiFilter = '';

    #[Url(as: 'tanggal')]
    public string $tanggalFilter = '';

    #[Url(as: 'q')]
    public string $searchFilter = '';

    #[Url(as: 'urut')]
    public string $urutanFilter = 'terbaru';

    public function getHeader(): ?View
    {
        return view('tamu-list-header', [
            'headerActions' => $this->getCachedHeaderActions(),
            'headerActionsAlignment' => $this->getHeaderActionsAlignment(),
        ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('dataTamuPribadi')
                ->label('Data Kunjungan Tamu')
                ->icon('heroicon-o-identification')
                ->color('gray')
                ->url(TamuResource::getUrl('index')),
            CreateAction::make()
                ->label('Tambah Penerimaan Tamu')
                ->icon('heroicon-o-plus-circle'),
        ];
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            SchemaView::make('tamu-preview-list')
                ->viewData(fn (): array => [
                    'kunjungan' => $this->getFilteredKunjungan(),
                    'instansiOptions' => $this->getInstansiOptions(),
                    'jenisFilter' => $this->jenisFilter,
                    'instansiFilter' => $this->instansiFilter,
                    'tanggalFilter' => $this->tanggalFilter,
                    'searchFilter' => $this->searchFilter,
                    'urutanFilter' => $this->urutanFilter,
                ]),
        ]);
    }

    public function setJenisFilter(string $jenis): void
    {
        if (in_array($jenis, ['semua', 'pribadi', 'rombongan'], true)) {
            $this->jenisFilter = $jenis;
        }
    }

    public function resetFilters(): void
    {
        $this->jenisFilter = 'semua';
        $this->instansiFilter = '';
        $this->tanggalFilter = '';
        $this->searchFilter = '';
        $this->urutanFilter = 'terbaru';
    }

    public function hapusKunjungan(string $jenis, int $id): void
    {
        if ($jenis === 'pribadi') {
            $record = Tamu::find($id);

            if (! $record || ! TamuResource::canDelete($record)) {
                abort(403);
            }

            $record->delete();
        } elseif ($jenis === 'rombongan') {
            $record = TamuRombongan::find($id);

            if (! $record || ! TamuRombonganResource::canDelete($record)) {
                abort(403);
            }

            $record->delete();
        } else {
            return;
        }

        Notification::make()
            ->title('Data kunjungan tamu berhasil dihapus.')
            ->success()
            ->send();
    }

    public function getInstansiOptions(): array
    {
        return collect()
            ->merge(Tamu::query()->whereNotNull('asal')->where('asal', '!=', '')->distinct()->pluck('asal'))
            ->merge(TamuRombongan::query()->whereNotNull('asal')->where('asal', '!=', '')->distinct()->pluck('asal'))
            ->map(fn ($value): string => trim((string) $value))
            ->filter()
            ->unique(fn (string $value): string => mb_strtolower($value))
            ->sort(SORT_NATURAL | SORT_FLAG_CASE)
            ->values()
            ->all();
    }

    public function getFilteredKunjungan(): array
    {
        $instansi = trim($this->instansiFilter);
        $tanggal = trim($this->tanggalFilter);
        $search = trim($this->searchFilter);
        $items = collect();

        if ($this->jenisFilter !== 'rombongan') {
            $query = Tamu::query()->with(['kategoriTamu', 'kamar']);

            if ($instansi !== '') {
                $query->where('asal', $instansi);
            }

            if ($tanggal !== '') {
                $query->where(function ($q) use ($tanggal): void {
                    $q->whereDate('tanggal_kunjungan', $tanggal)
                        ->orWhere(function ($fallback) use ($tanggal): void {
                            $fallback->whereNull('tanggal_kunjungan')
                                ->whereDate('created_at', $tanggal);
                        });
                });
            }

            if ($search !== '') {
                $like = '%'.$search.'%';
                $query->where(function ($q) use ($like): void {
                    $q->where('nama_tamu', 'like', $like)
                        ->orWhere('asal', 'like', $like)
                        ->orWhere('bertemu_dengan', 'like', $like)
                        ->orWhere('keperluan', 'like', $like);
                });
            }

            $items = $items->merge($query->get()->map(fn (Tamu $tamu): array => $this->normalizeTamu($tamu)));
        }

        if ($this->jenisFilter !== 'pribadi') {
            $query = TamuRombongan::query()->with(['kamar']);

            if ($instansi !== '') {
                $query->where('asal', $instansi);
            }

            if ($tanggal !== '') {
                $query->where(function ($q) use ($tanggal): void {
                    $q->whereDate('tanggal_checkin', $tanggal)
                        ->orWhere(function ($fallback) use ($tanggal): void {
                            $fallback->whereNull('tanggal_checkin')
                                ->whereDate('created_at', $tanggal);
                        });
                });
            }

            if ($search !== '') {
                $like = '%'.$search.'%';
                $query->where(function ($q) use ($like): void {
                    $q->where('nama_rombongan', 'like', $like)
                        ->orWhere('ketua_rombongan', 'like', $like)
                        ->orWhere('asal', 'like', $like)
                        ->orWhere('catatan', 'like', $like);
                });
            }

            $items = $items->merge($query->get()->map(fn (TamuRombongan $rombongan): array => $this->normalizeRombongan($rombongan)));
        }

        return $this->sortKunjungan($items)->values()->all();
    }

    protected function normalizeTamu(Tamu $tamu): array
    {
        $tanggal = $tamu->tanggal_kunjungan instanceof Carbon
            ? $tamu->tanggal_kunjungan
            : ($tamu->tanggal_kunjungan ? Carbon::parse($tamu->tanggal_kunjungan) : null);

        $tanggal = $tanggal ?? $tamu->created_at;
        $fotoUrl = $tamu->foto && Storage::disk('public')->exists($tamu->foto)
            ? Storage::disk('public')->url($tamu->foto)
            : null;

        $details = [];

        if (filled($tamu->keperluan)) {
            $details[] = ['label' => 'Keperluan', 'value' => $tamu->keperluan];
        }

        if (filled($tamu->bertemu_dengan)) {
            $details[] = ['label' => 'Bertemu Dengan', 'value' => $tamu->bertemu_dengan];
        }

        if ($tamu->status_menginap && $tamu->kamar?->nama_kamar) {
            $details[] = ['label' => 'Kamar', 'value' => $tamu->kamar->nama_kamar];
        }

        if (filled($tamu->nomor_hp)) {
            $details[] = ['label' => 'Nomor HP', 'value' => $tamu->nomor_hp];
        }

        return [
            'kunci' => 'pribadi-'.$tamu->id,
            'id' => $tamu->id,
            'jenis' => 'pribadi',
            'jenis_label' => 'Tamu Bukan Rombongan',
            'jenis_class' => 'is-pribadi',
            'nama' => $tamu->nama_tamu ?: 'Tanpa Nama',
            'nama_secondary' => null,
            'instansi' => $tamu->asal,
            'kategori' => $tamu->kategoriTamu?->nama ?: 'Tamu Pribadi',
            'tanggal' => $tanggal,
            'tanggal_label' => $tanggal?->format('d M Y') ?? '-',
            'jam_label' => filled($tamu->jam_masuk) ? substr((string) $tamu->jam_masuk, 0, 5) : null,
            'jumlah_label' => '1 orang',
            'status' => $tamu->status_kunjungan ?: 'Menunggu',
            'status_class' => $this->statusClass($tamu->status_kunjungan),
            'status_menginap' => (bool) $tamu->status_menginap,
            'foto_url' => $fotoUrl,
            'inisial' => $this->inisial($tamu->nama_tamu),
            'qrcode' => $tamu->qrcode,
            'qr_svg' => $this->renderQr($tamu->qrcode),
            'qr_label' => $tamu->qrcode ? 'QR Code Tamu' : null,
            'qr_extra' => 0,
            'details' => $details,
            'view_url' => TamuResource::getUrl('view', ['record' => $tamu->id]),
            'edit_url' => TamuResource::getUrl('edit', ['record' => $tamu->id]),
            'print_url' => route('id-card', $tamu),
            'can_delete' => TamuResource::canDelete($tamu),
            'sort_timestamp' => $tanggal?->timestamp ?? 0,
            'created_timestamp' => $tamu->created_at?->timestamp ?? 0,
        ];
    }

    protected function normalizeRombongan(TamuRombongan $rombongan): array
    {
        $tanggal = $rombongan->tanggal_checkin instanceof Carbon
            ? $rombongan->tanggal_checkin
            : ($rombongan->tanggal_checkin ? Carbon::parse($rombongan->tanggal_checkin) : null);

        $tanggal = $tanggal ?? $rombongan->created_at;
        $fotoUrl = $rombongan->foto && Storage::disk('public')->exists($rombongan->foto)
            ? Storage::disk('public')->url($rombongan->foto)
            : null;

        $kodeQrcodes = is_array($rombongan->kode_qrcodes)
            ? array_values(array_filter($rombongan->kode_qrcodes, fn ($code): bool => filled($code)))
            : [];

        $details = [];

        if (filled($rombongan->ketua_rombongan)) {
            $details[] = ['label' => 'Ketua Rombongan', 'value' => $rombongan->ketua_rombongan];
        }

        $details[] = [
            'label' => 'Jumlah Anggota',
            'value' => ($rombongan->jumlah_tamu ?: 1).' orang ('.($rombongan->jumlah_laki_dewasa ?? 0).' L, '.($rombongan->jumlah_wanita_dewasa ?? 0).' P, '.($rombongan->jumlah_anak_anak ?? 0).' A)',
        ];

        if (($rombongan->jumlah_bus ?? 0) > 0 || ($rombongan->jumlah_mobil ?? 0) > 0) {
            $details[] = [
                'label' => 'Kendaraan',
                'value' => trim(($rombongan->jumlah_bus ?? 0).' bus, '.($rombongan->jumlah_mobil ?? 0).' mobil', ', '),
            ];
        }

        if ($rombongan->status_menginap && $rombongan->kamar?->nama_kamar) {
            $details[] = ['label' => 'Kamar', 'value' => $rombongan->kamar->nama_kamar];
        }

        if (filled($rombongan->nomor_hp_ketua)) {
            $details[] = ['label' => 'Nomor HP Ketua', 'value' => $rombongan->nomor_hp_ketua];
        }

        $firstQr = $kodeQrcodes[0] ?? null;

        return [
            'kunci' => 'rombongan-'.$rombongan->id,
            'id' => $rombongan->id,
            'jenis' => 'rombongan',
            'jenis_label' => 'Tamu Rombongan',
            'jenis_class' => 'is-rombongan',
            'nama' => $rombongan->nama_rombongan ?: 'Tanpa Nama Rombongan',
            'nama_secondary' => $rombongan->ketua_rombongan ? 'Ketua: '.$rombongan->ketua_rombongan : null,
            'instansi' => $rombongan->asal,
            'kategori' => 'Rombongan',
            'tanggal' => $tanggal,
            'tanggal_label' => $tanggal?->format('d M Y') ?? '-',
            'jam_label' => null,
            'jumlah_label' => ($rombongan->jumlah_tamu ?: 1).' orang',
            'status' => $rombongan->status_kunjungan ?: 'Menunggu',
            'status_class' => $this->statusClass($rombongan->status_kunjungan),
            'status_menginap' => (bool) $rombongan->status_menginap,
            'foto_url' => $fotoUrl,
            'inisial' => $this->inisial($rombongan->nama_rombongan),
            'qrcode' => $firstQr,
            'qr_svg' => $this->renderQr($firstQr),
            'qr_label' => $firstQr ? 'QR Anggota' : null,
            'qr_extra' => max(0, count($kodeQrcodes) - 1),
            'details' => $details,
            'view_url' => TamuRombonganResource::getUrl('view', ['record' => $rombongan->id]),
            'edit_url' => TamuRombonganResource::getUrl('edit', ['record' => $rombongan->id]),
            'print_url' => null,
            'can_delete' => TamuRombonganResource::canDelete($rombongan),
            'sort_timestamp' => $tanggal?->timestamp ?? 0,
            'created_timestamp' => $rombongan->created_at?->timestamp ?? 0,
        ];
    }

    protected function sortKunjungan($items)
    {
        return match ($this->urutanFilter) {
            'terlama' => $items->sortBy(fn (array $item): string => $this->sortKey($item), SORT_NATURAL),
            'nama_asc' => $items->sortBy(fn (array $item): string => mb_strtolower($item['nama']), SORT_NATURAL),
            'nama_desc' => $items->sortByDesc(fn (array $item): string => mb_strtolower($item['nama']), SORT_NATURAL),
            default => $items->sortByDesc(fn (array $item): string => $this->sortKey($item), SORT_NATURAL),
        };
    }

    protected function sortKey(array $item): string
    {
        return sprintf('%012d-%012d', $item['sort_timestamp'], $item['created_timestamp']);
    }

    protected function statusClass(?string $status): string
    {
        return match ($status) {
            'Masuk' => 'is-info',
            'Menginap' => 'is-indigo',
            'Keluar' => 'is-gray',
            'Selesai' => 'is-success',
            default => 'is-warning',
        };
    }

    protected function inisial(?string $nama): string
    {
        $words = preg_split('/\s+/', trim((string) $nama)) ?: [];
        $words = array_values(array_filter($words));

        if (empty($words)) {
            return 'T';
        }

        $first = mb_substr($words[0], 0, 1);

        if (count($words) === 1) {
            return mb_strtoupper($first);
        }

        $last = mb_substr($words[count($words) - 1], 0, 1);

        return mb_strtoupper($first.$last);
    }

    protected function renderQr(?string $code): ?string
    {
        if (blank($code)) {
            return null;
        }

        return (string) QrCodeFacade::format('svg')->size(72)->generate($code);
    }
}
