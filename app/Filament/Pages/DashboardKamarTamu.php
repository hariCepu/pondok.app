<?php

namespace App\Filament\Pages;

use App\Filament\Resources\Kamars\KamarResource;
use App\Filament\Resources\TamuRombongans\TamuRombonganResource;
use App\Models\Kamar;
use App\Models\KamarTransaksi;
use App\Models\KategoriTamu;
use App\Models\StatusKamar;
use App\Models\Tamu;
use App\Models\TamuRombongan;
use App\Models\TipeKamar;
use App\Support\MenuAccess;
use BackedEnum;
use Carbon\Carbon;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class DashboardKamarTamu extends Page
{
    protected static ?string $title = 'Dashboard Check-In & Check-Out Kamar Tamu';

    protected static string|\UnitEnum|null $navigationGroup = 'PENGUNJUNG';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingOffice2;

    protected static ?string $navigationLabel = 'Dashboard Kamar Tamu';

    protected static ?int $navigationSort = 3;

    protected static bool $shouldRegisterNavigation = true;

    protected string $view = 'filament.pages.dashboard-kamar-tamu';

    public string $filterStatus = '';

    public string $filterJenisKamar = '';

    public string $filterTipeKamar = '';

    public string $filterKategoriTamu = '';

    public string $filterTanggalCheckin = '';

    public string $filterTanggalCheckout = '';

    public string $search = '';

    public bool $showCheckInModal = false;

    public $kamar_id = null;

    public $jenis_kamar_id = null;

    public $tipe_kamar_id = null;

    public $kategori_tamu_id = null;

    public string $jenis_tamu = 'pribadi';

    public $tamu_id = null;

    public $tamu_rombongan_id = null;

    public string $cariTamu = '';

    public string $tanggal_checkin = '';

    public string $tanggal_rencana_checkout = '';

    public $jumlah_penghuni = 1;

    public string $keterangan = '';

    public bool $showCheckOutModal = false;

    public $checkout_transaksi_id = null;

    public string $tanggal_checkout = '';

    public string $keterangan_checkout = '';

    public function mount(): void
    {
        $this->resetCheckInForm();
        $this->tanggal_checkout = now()->toDateString();
    }

    protected function resetCheckInForm(): void
    {
        $this->kamar_id = null;
        $this->jenis_kamar_id = null;
        $this->tipe_kamar_id = null;
        $this->kategori_tamu_id = null;
        $this->jenis_tamu = 'pribadi';
        $this->tamu_id = null;
        $this->tamu_rombongan_id = null;
        $this->cariTamu = '';
        $this->tanggal_checkin = now()->toDateString();
        $this->tanggal_rencana_checkout = now()->addDay()->toDateString();
        $this->jumlah_penghuni = 1;
        $this->keterangan = '';
    }

    public function updatedKamarId($value): void
    {
        $this->kamar_id = filled($value) ? (int) $value : null;
        $this->syncKamarDetails();
        $this->resetValidation(['kamar_id', 'jenis_kamar_id', 'tipe_kamar_id', 'kategori_tamu_id']);
    }

    public function updatedJenisKamarId($value): void
    {
        $this->kamar_id = filled($value) ? (int) $value : null;
        $this->syncKamarDetails();
        $this->resetValidation(['kamar_id', 'jenis_kamar_id', 'tipe_kamar_id', 'kategori_tamu_id']);
    }

    protected function syncKamarDetails(): void
    {
        if (! $this->kamar_id) {
            $this->jenis_kamar_id = null;

            return;
        }

        $this->jenis_kamar_id = $this->kamar_id;
        $kamar = Kamar::with(['tipeKamar', 'kategoriTamu'])->find($this->kamar_id);

        if ($kamar) {
            $this->tipe_kamar_id = $kamar->tipe_kamar_id;
            $this->kategori_tamu_id = $kamar->kategori_tamu_id;
        }
    }

    public function updatedJenisTamu(): void
    {
        $this->tamu_id = null;
        $this->tamu_rombongan_id = null;
        $this->cariTamu = '';
        $this->resetValidation(['tamu_id', 'tamu_rombongan_id']);
    }

    public function updatedTamuId($value): void
    {
        $this->tamu_id = filled($value) ? (int) $value : null;
        $this->jumlah_penghuni = 1;
        $this->resetValidation(['tamu_id']);
    }

    public function updatedTamuRombonganId($value): void
    {
        $this->tamu_rombongan_id = filled($value) ? (int) $value : null;
        $rom = $this->tamu_rombongan_id ? TamuRombongan::find($this->tamu_rombongan_id) : null;
        $this->jumlah_penghuni = max(1, (int) ($rom?->jumlah_tamu ?? 1));
        $this->resetValidation(['tamu_rombongan_id']);
    }

    public function openCheckInModal($kamarId = null): void
    {
        $this->resetValidation();
        $this->resetCheckInForm();

        if (filled($kamarId)) {
            $this->kamar_id = (int) $kamarId;
            $this->syncKamarDetails();
        }

        $this->showCheckInModal = true;
        $this->showCheckOutModal = false;
    }

    public function closeCheckInModal(): void
    {
        $this->showCheckInModal = false;
        $this->resetValidation();
    }

    public function openCheckOutModal($transaksiId): void
    {
        $this->resetValidation();
        $transaksi = KamarTransaksi::where('status', KamarTransaksi::STATUS_AKTIF)->find((int) $transaksiId);

        if (! $transaksi) {
            Notification::make()
                ->title('Transaksi check-in aktif tidak ditemukan.')
                ->warning()
                ->send();

            return;
        }

        $this->checkout_transaksi_id = $transaksi->id;
        $this->tanggal_checkout = now()->toDateString();
        $this->keterangan_checkout = '';
        $this->showCheckOutModal = true;
        $this->showCheckInModal = false;
    }

    public function closeCheckOutModal(): void
    {
        $this->showCheckOutModal = false;
        $this->checkout_transaksi_id = null;
        $this->resetValidation();
    }

    public function resetFilters(): void
    {
        $this->filterStatus = '';
        $this->filterJenisKamar = '';
        $this->filterTipeKamar = '';
        $this->filterKategoriTamu = '';
        $this->filterTanggalCheckin = '';
        $this->filterTanggalCheckout = '';
        $this->search = '';
    }

    public function submitCheckIn(): void
    {
        $this->resetErrorBag();
        $this->kamar_id = filled($this->kamar_id) ? (int) $this->kamar_id : null;
        $this->jenis_kamar_id = filled($this->jenis_kamar_id) ? (int) $this->jenis_kamar_id : null;
        $this->tipe_kamar_id = filled($this->tipe_kamar_id) ? (int) $this->tipe_kamar_id : null;
        $this->kategori_tamu_id = filled($this->kategori_tamu_id) ? (int) $this->kategori_tamu_id : null;
        $this->tamu_id = filled($this->tamu_id) ? (int) $this->tamu_id : null;
        $this->tamu_rombongan_id = filled($this->tamu_rombongan_id) ? (int) $this->tamu_rombongan_id : null;
        $this->jumlah_penghuni = max(1, (int) $this->jumlah_penghuni);

        $this->validate([
            'kamar_id' => ['required', 'integer', 'exists:kamars,id'],
            'jenis_kamar_id' => ['required', 'integer', 'exists:kamars,id'],
            'tipe_kamar_id' => ['required', 'integer', 'exists:tipe_kamars,id'],
            'kategori_tamu_id' => ['required', 'integer', 'exists:kategori_tamus,id'],
            'jenis_tamu' => ['required', Rule::in(['pribadi', 'rombongan'])],
            'tamu_id' => ['nullable', 'required_if:jenis_tamu,pribadi', 'integer', 'exists:tamus,id'],
            'tamu_rombongan_id' => ['nullable', 'required_if:jenis_tamu,rombongan', 'integer', 'exists:tamu_rombongans,id'],
            'tanggal_checkin' => ['required', 'date'],
            'tanggal_rencana_checkout' => ['required', 'date', 'after_or_equal:tanggal_checkin'],
            'jumlah_penghuni' => ['required', 'integer', 'min:1'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ], [
            'kamar_id.required' => 'Kamar wajib dipilih.',
            'jenis_kamar_id.required' => 'Jenis kamar wajib dipilih.',
            'tipe_kamar_id.required' => 'Tipe kamar wajib dipilih.',
            'kategori_tamu_id.required' => 'Kategori tamu wajib dipilih.',
            'tamu_id.required_if' => 'Tamu pribadi wajib dipilih.',
            'tamu_rombongan_id.required_if' => 'Tamu rombongan wajib dipilih.',
            'tanggal_checkin.required' => 'Tanggal check-in wajib diisi.',
            'tanggal_rencana_checkout.required' => 'Tanggal rencana check-out wajib diisi.',
            'tanggal_rencana_checkout.after_or_equal' => 'Tanggal check-out tidak boleh lebih awal dari tanggal check-in.',
        ]);

        if ((int) $this->jenis_kamar_id !== (int) $this->kamar_id) {
            $this->addError('jenis_kamar_id', 'Jenis kamar harus sesuai dengan kamar yang dipilih.');

            return;
        }

        $transaksi = DB::transaction(function () {
            $kamar = Kamar::with(['statusKamar', 'tipeKamar', 'kategoriTamu'])
                ->lockForUpdate()
                ->find((int) $this->kamar_id);

            if (! $kamar) {
                $this->addError('kamar_id', 'Kamar tidak ditemukan.');

                return null;
            }

            $statusNama = $kamar->statusKamar?->nama;

            if (! $this->isStatusReady($statusNama)) {
                $this->addError('kamar_id', 'Kamar belum Ready (status saat ini: '.($statusNama ?? '-').') dan tidak dapat di-check-in.');

                return null;
            }

            if (KamarTransaksi::where('kamar_id', $kamar->id)
                ->where('status', KamarTransaksi::STATUS_AKTIF)
                ->lockForUpdate()
                ->exists()) {
                $this->addError('kamar_id', 'Kamar sudah memiliki transaksi check-in aktif.');

                return null;
            }

            $tanggalCheckin = Carbon::parse($this->tanggal_checkin)->toDateString();
            $tanggalRencanaCheckout = Carbon::parse($this->tanggal_rencana_checkout)->toDateString();
            $lamaRencana = max(0, (int) Carbon::parse($tanggalCheckin)->diffInDays(Carbon::parse($tanggalRencanaCheckout)));

            if ($this->jenis_tamu === 'pribadi') {
                $tamu = Tamu::lockForUpdate()->find((int) $this->tamu_id);

                if (! $tamu) {
                    $this->addError('tamu_id', 'Tamu tidak ditemukan.');

                    return null;
                }

                if (KamarTransaksi::where('tamu_id', $tamu->id)
                    ->where('status', KamarTransaksi::STATUS_AKTIF)
                    ->exists()) {
                    $this->addError('tamu_id', 'Tamu masih memiliki transaksi check-in aktif.');

                    return null;
                }

                $namaTamu = $tamu->nama_tamu;
            } else {
                $rom = TamuRombongan::lockForUpdate()->find((int) $this->tamu_rombongan_id);

                if (! $rom) {
                    $this->addError('tamu_rombongan_id', 'Tamu rombongan tidak ditemukan.');

                    return null;
                }

                if (KamarTransaksi::where('tamu_rombongan_id', $rom->id)
                    ->where('status', KamarTransaksi::STATUS_AKTIF)
                    ->exists()) {
                    $this->addError('tamu_rombongan_id', 'Tamu rombongan masih memiliki transaksi check-in aktif.');

                    return null;
                }

                $namaTamu = $rom->nama_rombongan;
            }

            $transaksi = KamarTransaksi::create([
                'kamar_id' => $kamar->id,
                'nama_kamar' => $kamar->nama_kamar,
                'jenis_tamu' => $this->jenis_tamu,
                'tamu_id' => $this->jenis_tamu === 'pribadi' ? $this->tamu_id : null,
                'tamu_rombongan_id' => $this->jenis_tamu === 'rombongan' ? $this->tamu_rombongan_id : null,
                'nama_tamu' => $namaTamu,
                'kategori_tamu_id' => $this->kategori_tamu_id,
                'tipe_kamar_id' => $this->tipe_kamar_id,
                'tanggal_checkin' => $tanggalCheckin,
                'tanggal_rencana_checkout' => $tanggalRencanaCheckout,
                'lama_menginap' => $lamaRencana,
                'jumlah_penghuni' => $this->jumlah_penghuni,
                'keterangan' => filled($this->keterangan) ? $this->keterangan : null,
                'status' => KamarTransaksi::STATUS_AKTIF,
                'petugas_checkin_id' => auth()->id(),
                'checked_in_at' => now(),
            ]);

            if ($this->jenis_tamu === 'pribadi') {
                Tamu::whereKey($this->tamu_id)->update([
                    'kamar_id' => $kamar->id,
                    'status_menginap' => true,
                    'tanggal_checkin' => $tanggalCheckin,
                    'tanggal_checkout' => $tanggalRencanaCheckout,
                    'lama_menginap' => $lamaRencana,
                    'status_kunjungan' => 'Menginap',
                ]);
            } else {
                TamuRombongan::whereKey($this->tamu_rombongan_id)->update([
                    'kamar_id' => $kamar->id,
                    'status_menginap' => true,
                    'tanggal_checkin' => $tanggalCheckin,
                    'tanggal_checkout' => $tanggalRencanaCheckout,
                    'lama_menginap' => $lamaRencana,
                    'status_kunjungan' => 'Masuk',
                ]);
            }

            $adaTamuId = StatusKamar::where('nama', 'Ada Tamu')->value('id');

            if ($adaTamuId) {
                Kamar::whereKey($kamar->id)->update(['status_kamar_id' => $adaTamuId]);
            }

            return $transaksi;
        });

        if (! $transaksi) {
            return;
        }

        $this->showCheckInModal = false;
        $this->resetCheckInForm();

        Notification::make()
            ->title('Check-in berhasil disimpan.')
            ->body($transaksi->nama_tamu.' masuk ke kamar '.$transaksi->nama_kamar.'.')
            ->success()
            ->send();
    }

    public function submitCheckOut(): void
    {
        $this->resetErrorBag();

        $this->validate([
            'tanggal_checkout' => ['required', 'date'],
            'keterangan_checkout' => ['nullable', 'string', 'max:1000'],
        ], [
            'tanggal_checkout.required' => 'Tanggal check-out wajib diisi.',
        ]);

        $transaksiAktif = KamarTransaksi::find((int) $this->checkout_transaksi_id);

        if (! $transaksiAktif || $transaksiAktif->status !== KamarTransaksi::STATUS_AKTIF) {
            $this->addError('checkout_transaksi_id', 'Transaksi check-in aktif tidak ditemukan.');

            return;
        }

        if (Carbon::parse($this->tanggal_checkout)->lt(Carbon::parse($transaksiAktif->tanggal_checkin))) {
            $this->addError('tanggal_checkout', 'Tanggal check-out tidak boleh lebih awal dari tanggal check-in.');

            return;
        }

        $berhasil = DB::transaction(function () {
            $transaksi = KamarTransaksi::lockForUpdate()->find((int) $this->checkout_transaksi_id);

            if (! $transaksi || $transaksi->status !== KamarTransaksi::STATUS_AKTIF) {
                $this->addError('checkout_transaksi_id', 'Transaksi check-in aktif tidak ditemukan.');

                return false;
            }

            $tanggalCheckout = Carbon::parse($this->tanggal_checkout)->toDateString();
            $lamaMenginap = max(0, (int) Carbon::parse($transaksi->tanggal_checkin)->diffInDays(Carbon::parse($tanggalCheckout)));

            $transaksi->update([
                'status' => KamarTransaksi::STATUS_CHECKOUT,
                'tanggal_checkout' => $tanggalCheckout,
                'checked_out_at' => now(),
                'lama_menginap' => $lamaMenginap,
                'petugas_checkout_id' => auth()->id(),
                'keterangan' => filled($this->keterangan_checkout) ? $this->keterangan_checkout : $transaksi->keterangan,
            ]);

            if ($transaksi->jenis_tamu === 'pribadi' && $transaksi->tamu_id) {
                $tamu = Tamu::find($transaksi->tamu_id);
                if ($tamu) {
                    $tamu->update([
                        'kamar_id' => null,
                        'status_menginap' => false,
                        'tanggal_checkout' => $tanggalCheckout,
                        'lama_menginap' => $lamaMenginap,
                        'status_kunjungan' => 'Keluar',
                    ]);
                }
            } elseif ($transaksi->jenis_tamu === 'rombongan' && $transaksi->tamu_rombongan_id) {
                $rom = TamuRombongan::find($transaksi->tamu_rombongan_id);
                if ($rom) {
                    $rom->update([
                        'kamar_id' => null,
                        'status_menginap' => false,
                        'tanggal_checkout' => $tanggalCheckout,
                        'lama_menginap' => $lamaMenginap,
                        'status_kunjungan' => 'Selesai',
                    ]);
                }
            }

            $kosongId = StatusKamar::where('nama', 'Kosong')->value('id');

            if ($kosongId && $transaksi->kamar_id) {
                Kamar::whereKey($transaksi->kamar_id)->update(['status_kamar_id' => $kosongId]);
            }

            return true;
        });

        if (! $berhasil) {
            return;
        }

        $this->showCheckOutModal = false;
        $this->checkout_transaksi_id = null;
        $this->keterangan_checkout = '';

        Notification::make()
            ->title('Check-out berhasil disimpan.')
            ->success()
            ->send();
    }

    public function statusCategory(?string $status): string
    {
        $nama = Str::lower(trim((string) $status));

        if ($nama === '') {
            return 'belum_ready';
        }

        if (Str::contains($nama, ['ada tamu', 'terisi', 'occupied'])) {
            return 'terisi';
        }

        if (Str::contains($nama, ['perawatan', 'maintenance', 'rusak'])) {
            return 'perawatan';
        }

        if (Str::contains($nama, ['belum', 'not ready', 'belum ready'])) {
            return 'belum_ready';
        }

        if (Str::contains($nama, ['sudah dibersihkan', 'ready', 'kosong', 'tersedia', 'siap'])) {
            return 'tersedia';
        }

        return 'belum_ready';
    }

    public function isStatusReady(?string $status): bool
    {
        return $this->statusCategory($status) === 'tersedia';
    }

    public function statusClass(?string $status): string
    {
        return match ($this->statusCategory($status)) {
            'tersedia' => 'is-green',
            'terisi' => 'is-orange',
            'belum_ready' => 'is-blue',
            'perawatan' => 'is-red',
            default => 'is-gray',
        };
    }

    public function getData(): array
    {
        $kamarQuery = Kamar::query()->with(['tipeKamar', 'statusKamar', 'kategoriTamu']);

        if (filled($this->filterStatus)) {
            $kamarQuery->where('status_kamar_id', (int) $this->filterStatus);
        }

        if (filled($this->filterJenisKamar)) {
            $kamarQuery->whereKey((int) $this->filterJenisKamar);
        }

        if (filled($this->filterTipeKamar)) {
            $kamarQuery->where('tipe_kamar_id', (int) $this->filterTipeKamar);
        }

        if (filled($this->filterKategoriTamu)) {
            $kamarQuery->where('kategori_tamu_id', (int) $this->filterKategoriTamu);
        }

        if (filled($this->filterTanggalCheckin)) {
            $tanggal = $this->filterTanggalCheckin;
            $kamarQuery->whereHas('transaksiAktif', fn ($q) => $q->whereDate('tanggal_checkin', $tanggal));
        }

        if (filled($this->filterTanggalCheckout)) {
            $tanggal = $this->filterTanggalCheckout;
            $kamarQuery->whereHas('transaksiAktif', function ($q) use ($tanggal): void {
                $q->whereDate('tanggal_checkout', $tanggal)
                    ->orWhere(function ($q2) use ($tanggal): void {
                        $q2->whereNull('tanggal_checkout')
                            ->whereDate('tanggal_rencana_checkout', $tanggal);
                    });
            });
        }

        if (filled(trim($this->search))) {
            $search = trim($this->search);
            $like = '%'.$search.'%';
            $kamarQuery->where(function ($q) use ($like): void {
                $q->where('nama_kamar', 'like', $like)
                    ->orWhereHas('transaksiAktif', fn ($t) => $t->where('nama_tamu', 'like', $like));
            });
        }

        $kamar = $kamarQuery->orderBy('nama_kamar')->get();

        $aktifTransaksi = KamarTransaksi::query()
            ->with(['kategoriTamu', 'tipeKamar'])
            ->where('status', KamarTransaksi::STATUS_AKTIF)
            ->whereIn('kamar_id', $kamar->pluck('id'))
            ->get()
            ->keyBy('kamar_id');

        $statusKamarList = StatusKamar::orderBy('nama')->get();
        $allKamar = Kamar::with('statusKamar')->get();
        $kategoriCounts = [
            'tersedia' => 0,
            'terisi' => 0,
            'belum_ready' => 0,
            'perawatan' => 0,
        ];

        foreach ($allKamar as $itemKamar) {
            $kategoriCounts[$this->statusCategory($itemKamar->statusKamar?->nama)]++;
        }
        $tipeKamarList = TipeKamar::orderBy('nama')->get();
        $kategoriTamuList = KategoriTamu::orderBy('nama')->get();
        $kamarList = Kamar::with(['tipeKamar', 'statusKamar', 'kategoriTamu'])->orderBy('nama_kamar')->get();

        $tamuQuery = Tamu::query()->orderBy('nama_tamu');
        if (filled(trim($this->cariTamu))) {
            $like = '%'.trim($this->cariTamu).'%';
            $tamuQuery->where(function ($q) use ($like): void {
                $q->where('nama_tamu', 'like', $like)
                    ->orWhere('asal', 'like', $like)
                    ->orWhere('nomor_hp', 'like', $like);
            });
        }
        $tamuOptions = $tamuQuery->limit(100)->get(['id', 'nama_tamu', 'asal']);
        if ($this->tamu_id) {
            $selected = Tamu::find($this->tamu_id);
            if ($selected && ! $tamuOptions->contains('id', $selected->id)) {
                $tamuOptions = $tamuOptions->prepend($selected);
            }
        }

        $rombonganQuery = TamuRombongan::query()->orderBy('nama_rombongan');
        if (filled(trim($this->cariTamu))) {
            $like = '%'.trim($this->cariTamu).'%';
            $rombonganQuery->where(function ($q) use ($like): void {
                $q->where('nama_rombongan', 'like', $like)
                    ->orWhere('ketua_rombongan', 'like', $like)
                    ->orWhere('asal', 'like', $like);
            });
        }
        $romOptions = $rombonganQuery->limit(100)->get(['id', 'nama_rombongan', 'ketua_rombongan', 'asal']);
        if ($this->tamu_rombongan_id) {
            $selected = TamuRombongan::find($this->tamu_rombongan_id);
            if ($selected && ! $romOptions->contains('id', $selected->id)) {
                $romOptions = $romOptions->prepend($selected);
            }
        }

        $checkoutTransaksi = $this->checkout_transaksi_id
            ? KamarTransaksi::with(['kamar', 'kategoriTamu', 'tipeKamar'])->find($this->checkout_transaksi_id)
            : null;

        $checkoutLama = null;
        if ($checkoutTransaksi && filled($this->tanggal_checkout)) {
            $checkoutLama = max(0, (int) Carbon::parse($checkoutTransaksi->tanggal_checkin)->diffInDays(Carbon::parse($this->tanggal_checkout)));
        }

        $riwayatCheckin = KamarTransaksi::with(['petugasCheckin', 'kamar'])
            ->latest('checked_in_at')
            ->latest('id')
            ->limit(50)
            ->get();

        $riwayatCheckout = KamarTransaksi::with(['petugasCheckout', 'kamar'])
            ->where('status', KamarTransaksi::STATUS_CHECKOUT)
            ->latest('checked_out_at')
            ->latest('id')
            ->limit(50)
            ->get();

        return [
            'kamar' => $kamar,
            'aktifTransaksi' => $aktifTransaksi,
            'totalKamar' => $allKamar->count(),
            'kamarTersedia' => $kategoriCounts['tersedia'],
            'kamarTerisi' => $kategoriCounts['terisi'],
            'kamarBelumReady' => $kategoriCounts['belum_ready'],
            'kamarPerawatan' => $kategoriCounts['perawatan'],
            'hasPerawatanStatus' => $statusKamarList->contains('nama', 'Perawatan'),
            'checkinHariIni' => KamarTransaksi::whereDate('tanggal_checkin', today())->count(),
            'checkoutHariIni' => KamarTransaksi::where('status', KamarTransaksi::STATUS_CHECKOUT)->whereDate('tanggal_checkout', today())->count(),
            'statusKamarList' => $statusKamarList,
            'tipeKamarList' => $tipeKamarList,
            'kategoriTamuList' => $kategoriTamuList,
            'kamarList' => $kamarList,
            'tamuOptions' => $tamuOptions,
            'romOptions' => $romOptions,
            'checkoutTransaksi' => $checkoutTransaksi,
            'checkoutLama' => $checkoutLama,
            'riwayatCheckin' => $riwayatCheckin,
            'riwayatCheckout' => $riwayatCheckout,
        ];
    }

    public static function canAccess(): bool
    {
        return MenuAccess::can(static::class)
            || MenuAccess::can(KamarResource::class)
            || MenuAccess::can(TamuRombonganResource::class);
    }
}
