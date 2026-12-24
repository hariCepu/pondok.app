<?php

namespace App\Services;

use App\Models\Izin;
use App\Models\NotifikasiWali;
use App\Models\Pelanggaran;
use App\Models\Pengaturan;
use App\Models\PresensiKegiatan;
use App\Models\ProgressPengajian;
use App\Models\Santri;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;

/**
 * Layanan data Portal Wali Santri.
 *
 * SEMUA query harus dibatasi berdasarkan relasi wali -> santri.
 * Jangan pernah memanggil data santri lain di luar santri milik wali.
 */
class PortalWaliService
{
    /**
     * Ambil santri milik wali secara aman.
     * $santriId bisa null -> semua santri wali, atau satu id tertentu.
     *
     * @return Collection|Santri
     */
    public function santrisUtama(User $user, ?int $santriId = null)
    {
        $santris = $user->santris()
            ->with(['status', 'pelajar', 'kamarSantri'])
            ->get();

        if ($santriId !== null) {
            return $santris->firstWhere('id', $santriId);
        }

        return $santris;
    }

    /**
     * Pastikan santri benar-benar milik wali.
     * Throw jika tidak -> keamanan backend.
     */
    public function pastikanMilikWali(User $user, int $santriId)
    {
        $exists = $user->santris()->where('santris.id', $santriId)->exists();

        if (! $exists) {
            abort(403, 'Anda tidak memiliki akses ke data santri ini.');
        }

        return $santriId;
    }

    public function dataAnak(User $user, $santri)
    {
        return [
            'id' => $santri->id,
            'nis' => $santri->nis,
            'nama' => $santri->nama,
            'foto' => $santri->foto ? \Storage::url($santri->foto) : null,
            'kelas' => optional($santri->pelajar)->nama,
            'kamar' => optional($santri->kamarSantri)->nama_kamar,
            'status' => optional($santri->status)->nama,
            'tipe_boarding' => $santri->tipe_boarding,
            'tipe_boarding_label' => $santri->tipe_boarding_label,
            'hubungan' => $santri->pivot?->hubungan,
            'aktif' => (bool) $santri->aktif,
        ];
    }

    /**
     * Timeline kegiatan per santri per tanggal.
     * Sumber data = presensi_kegiatans (data nyata).
     */
    public function timeline(User $user, int $santriId, ?string $tanggal = null): array
    {
        $this->pastikanMilikWali($user, $santriId);

        $tanggal = $tanggal ?: now()->toDateString();

        $presensis = PresensiKegiatan::where('santri_id', $santriId)
            ->whereDate('tanggal', $tanggal)
            ->with(['kegiatan', 'jadwalKegiatan'])
            ->get();

        return $presensis
            ->sortBy(fn ($p) => $p->jadwalKegiatan?->jam_mulai ?? $p->jam_presensi)
            ->values()
            ->map(function ($p) {
                return [
                    'presensi_id' => $p->id,
                    'jam_mulai' => optional($p->jadwalKegiatan)->jam_mulai?->format('H:i'),
                    'jam_presensi' => $p->jam_presensi ? substr($p->jam_presensi, 0, 5) : null,
                    'kegiatan' => optional($p->kegiatan)->nama,
                    'kategori' => optional($p->kegiatan?->kategoriKegiatan)->nama,
                    'lokasi' => optional($p->kegiatan)->lokasi,
                    'status' => $p->status,
                    'status_label' => $p->status_label,
                    'metode' => $p->metode,
                    'metode_label' => $p->metode_label,
                ];
            })
            ->all();
    }

    /**
     * Ringkasan kehadiran santri pada rentang tanggal (untuk dashboard & laporan).
     */
    public function ringkasanKehadiran(User $user, int $santriId, $start, $end): array
    {
        $this->pastikanMilikWali($user, $santriId);

        $presensis = PresensiKegiatan::where('santri_id', $santriId)
            ->whereBetween('tanggal', [$start, $end])
            ->get();

        $total = $presensis->count();
        $hadir = $presensis->where('status', 'hadir')->count();
        $terlambat = $presensis->where('status', 'terlambat')->count();
        $izin = $presensis->where('status', 'izin')->count();
        $sakit = $presensis->where('status', 'sakit')->count();
        $tidakHadir = $presensis->where('status', 'tidak_hadir')->count();

        $efektifHadir = $hadir + $terlambat;
        $persentase = $total > 0 ? round(($efektifHadir / $total) * 100, 1) : 0;

        return [
            'total' => $total,
            'hadir' => $hadir,
            'terlambat' => $terlambat,
            'izin' => $izin,
            'sakit' => $sakit,
            'tidak_hadir' => $tidakHadir,
            'persentase_kehadiran' => $persentase,
        ];
    }

    public function dataDashboard(User $user, int $santriId): array
    {
        $this->pastikanMilikWali($user, $santriId);

        $santri = $this->santrisUtama($user, $santriId);

        return [
            'anak' => $this->dataAnak($user, $santri),
            'kehadiran_hari_ini' => $this->ringkasanKehadiran($user, $santriId, now()->toDateString(), now()->toDateString()),
            'timeline_hari_ini' => $this->timeline($user, $santriId, now()->toDateString()),
            'notifikasi' => $this->notifikasi($user, $santriId, 5),
        ];
    }

    public function notifikasi(User $user, ?int $santriId = null, int $limit = 10)
    {
        $query = NotifikasiWali::where('user_id', $user->id);

        if ($santriId !== null) {
            $query->where('santri_id', $santriId);
        }

        return $query->latest()->limit($limit)->get()->map(function ($n) {
            return [
                'id' => $n->id,
                'tipe' => $n->tipe,
                'judul' => $n->judul,
                'pesan' => $n->pesan,
                'santri_id' => $n->santri_id,
                'dibaca' => (bool) $n->dibaca,
                'created_at' => $n->created_at?->toIso8601String(),
            ];
        });
    }

    /**
     * Tandai notifikasi wali sebagai dibaca.
     */
    public function tandaiDibaca(User $user, int $notifikasiId): bool
    {
        $n = NotifikasiWali::where('id', $notifikasiId)
            ->where('user_id', $user->id)
            ->first();

        if (! $n) {
            abort(403, 'Notifikasi tidak ditemukan untuk pengguna ini.');
        }

        if (! $n->dibaca) {
            $n->update([
                'dibaca' => true,
                'dibaca_at' => now(),
            ]);
        }

        return true;
    }

    /**
     * Laporan kehadiran santri.
     * Periode: harian | mingguan | bulanan (atau rentang tanggal manual).
     * Filter opsional: kategori_kegiatan_id.
     */
    public function laporanKehadiran(User $user, int $santriId, ?string $periode = null, ?string $tanggal = null, ?int $kategoriKegiatan = null): array
    {
        $this->pastikanMilikWali($user, $santriId);

        $periode = $periode ?: 'harian';
        $tanggal = $tanggal ? Carbon::parse($tanggal) : now();
        $kategori = $kategoriKegiatan && $kategoriKegiatan > 0 ? $kategoriKegiatan : null;

        $start = $tanggal->copy();
        $end = $tanggal->copy();

        switch ($periode) {
            case 'mingguan':
                $start = $tanggal->copy()->startOfWeek();
                $end = $tanggal->copy()->endOfWeek();
                break;
            case 'bulanan':
                $start = $tanggal->copy()->startOfMonth();
                $end = $tanggal->copy()->endOfMonth();
                break;
        }

        $query = PresensiKegiatan::where('santri_id', $santriId)
            ->whereBetween('tanggal', [$start->toDateString(), $end->toDateString()]);

        if ($kategori) {
            $query->whereHas('kegiatan', fn ($q) => $q->where('kategori_kegiatan_id', $kategori));
        }

        $presensis = $query->with(['kegiatan.kategoriKegiatan', 'jadwalKegiatan'])->get();

        $perHari = $presensis
            ->groupBy(fn ($p) => $p->tanggal->format('Y-m-d'))
            ->map(fn ($list) => [
                'tanggal' => $list->first()->tanggal->format('Y-m-d'),
                'tanggal_label' => $list->first()->tanggal->translatedFormat('l, d M Y'),
                'total' => $list->count(),
                'hadir' => $list->where('status', 'hadir')->count(),
                'terlambat' => $list->where('status', 'terlambat')->count(),
                'izin' => $list->where('status', 'izin')->count(),
                'sakit' => $list->where('status', 'sakit')->count(),
                'tidak_hadir' => $list->where('status', 'tidak_hadir')->count(),
            ])
            ->sortKeys()
            ->values();

        // Ringkasan dihitung DARI data yang sudah difilter (kategori) agar konsisten dgn per_hari.
        $total = $presensis->count();
        $hadir = $presensis->where('status', 'hadir')->count();
        $terlambat = $presensis->where('status', 'terlambat')->count();
        $efektifHadir = $hadir + $terlambat;
        $ringkasan = [
            'total' => $total,
            'hadir' => $hadir,
            'terlambat' => $terlambat,
            'izin' => $presensis->where('status', 'izin')->count(),
            'sakit' => $presensis->where('status', 'sakit')->count(),
            'tidak_hadir' => $presensis->where('status', 'tidak_hadir')->count(),
            'persentase_kehadiran' => $total > 0 ? round(($efektifHadir / $total) * 100, 1) : 0,
        ];

        return [
            'periode' => $periode,
            'start' => $start->toDateString(),
            'end' => $end->toDateString(),
            'kategori_kegiatan_id' => $kategori,
            'ringkasan' => $ringkasan,
            'per_hari' => $perHari,
        ];
    }

    /**
     * Ringkasan perkembangan santri per kategori kegiatan.
     * Status akhir (Baik / Perlu Perhatian / Perlu Pembinaan) diambil dari
     * konfigurasi Admin di tabel `pengaturans` (bukan hardcode).
     */
    public function perkembangan(User $user, int $santriId, ?string $bulan = null): array
    {
        $this->pastikanMilikWali($user, $santriId);

        $tanggal = $bulan ? Carbon::parse($bulan.'-01') : now();
        $start = $tanggal->copy()->startOfMonth();
        $end = $tanggal->copy()->endOfMonth();

        $presensis = PresensiKegiatan::where('santri_id', $santriId)
            ->whereBetween('tanggal', [$start->toDateString(), $end->toDateString()])
            ->with(['kegiatan.kategoriKegiatan'])
            ->get();

        // Konfigurasi admin untuk batas status perkembangan
        $batasBaik = (float) Pengaturan::getValue('portal_status_batas_baik', 85);
        $batasPerhatian = (float) Pengaturan::getValue('portal_status_batas_perhatian', 70);
        $labelBaik = Pengaturan::getValue('portal_status_label_baik', 'Baik');
        $labelPerhatian = Pengaturan::getValue('portal_status_label_perhatian', 'Perlu Perhatian');
        $labelPembinaan = Pengaturan::getValue('portal_status_label_pembinaan', 'Perlu Pembinaan');

        // Kelompokkan per kategori kegiatan
        $perKategori = $presensis->groupBy(fn ($p) => optional($p->kegiatan?->kategoriKegiatan)->nama ?? 'Tanpa Kategori');

        $kategoriList = $perKategori->map(function ($list, $nama) {
            $total = $list->count();
            $efektif = $list->whereIn('status', ['hadir', 'terlambat'])->count();
            $persentase = $total > 0 ? round(($efektif / $total) * 100, 1) : 0;

            return [
                'kategori' => $nama,
                'total' => $total,
                'present' => $efektif,
                'persentase_kehadiran' => $persentase,
            ];
        })->values();

        $total = $presensis->count();
        $efektif = $presensis->whereIn('status', ['hadir', 'terlambat'])->count();
        $persentaseGlobal = $total > 0 ? round(($efektif / $total) * 100, 1) : 0;

        // Penentuan status dari konfigurasi
        $status = $labelPembinaan;
        if ($persentaseGlobal >= $batasBaik) {
            $status = $labelBaik;
        } elseif ($persentaseGlobal >= $batasPerhatian) {
            $status = $labelPerhatian;
        }

        return [
            'bulan' => $tanggal->format('Y-m'),
            'bulan_label' => $tanggal->translatedFormat('F Y'),
            'status_perkembangan' => $status,
            'persentase_kehadiran' => $persentaseGlobal,
            'konfigurasi' => [
                'batas_baik' => $batasBaik,
                'batas_perhatian' => $batasPerhatian,
            ],
            'per_kategori' => $kategoriList,
        ];
    }

    /**
     * Pelanggaran & pembinaan yang TIDAK ditampilkan secara otomatis.
     * Hanya yang `tampil_ke_wali = true` yang terlihat wali.
     */
    public function pelanggaran(User $user, int $santriId): array
    {
        $this->pastikanMilikWali($user, $santriId);

        $pelanggarans = Pelanggaran::with(['jenisPelanggaran', 'pembinaans.pembina'])
            ->where('santri_id', $santriId)
            ->where('tampil_ke_wali', true)
            ->orderBy('tanggal', 'desc')
            ->get();

        $data = $pelanggarans->map(function ($pl) {
            return [
                'id' => $pl->id,
                'tanggal' => $pl->tanggal?->format('Y-m-d'),
                'jenis' => optional($pl->jenisPelanggaran)->nama,
                'kategori' => optional($pl->jenisPelanggaran)->kategori,
                'tingkat' => optional($pl->jenisPelanggaran)->tingkat,
                'keterangan' => $pl->keterangan,
                'pembinaans' => $pl->pembinaans->map(function ($pb) {
                    return [
                        'id' => $pb->id,
                        'tanggal' => $pb->tanggal?->format('Y-m-d'),
                        'status' => $pb->status,
                        'status_label' => $pb->status_label,
                        'verifikasi' => (bool) $pb->verifikasi,
                        'catatan' => $pb->catatan,
                        'pembina' => optional($pb->pembina)->nama,
                        'konsekuensi' => optional($pb->aturanKafarah)->konsekuensi,
                        'bentuk_pembinaan' => optional($pb->aturanKafarah)->bentuk_pembinaan,
                    ];
                }),
            ];
        });

        return [
            'total' => $data->count(),
            'data' => $data->values(),
        ];
    }

    /**
     * Ajukan izin untuk santri oleh wali.
     */
    public function ajukanIzin(User $user, int $santriId, array $input)
    {
        $this->pastikanMilikWali($user, $santriId);

        $izin = Izin::create([
            'santri_id' => $santriId,
            'user_id' => $user->id,
            'jenis' => $input['jenis'] ?? null,
            'tanggal_mulai' => $input['tanggal_mulai'],
            'tanggal_selesai' => $input['tanggal_selesai'] ?? $input['tanggal_mulai'],
            'alasan' => $input['alasan'] ?? null,
            'status' => 'menunggu',
        ]);

        return $izin;
    }

    /**
     * Daftar izin santri untuk wali (riwayat).
     */
    public function daftarIzin(User $user, int $santriId): array
    {
        $this->pastikanMilikWali($user, $santriId);

        $izins = Izin::where('santri_id', $santriId)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($i) {
                return [
                    'id' => $i->id,
                    'jenis' => $i->jenis,
                    'tanggal_mulai' => $i->tanggal_mulai?->format('Y-m-d'),
                    'tanggal_selesai' => $i->tanggal_selesai?->format('Y-m-d'),
                    'alasan' => $i->alasan,
                    'status' => $i->status,
                    'status_label' => $i->status_label,
                    'catatan_pondok' => $i->catatan_pondok,
                    'disetujui_oleh' => optional($i->penyetuju)->name,
                    'created_at' => $i->created_at?->toIso8601String(),
                ];
            });

        return $izins->all();
    }

    /**
     * Kemajuan belajar / pengajian santri per bidang.
     * Menampilkan sejauh mana santri sudah sampai di tiap bidang.
     */
    public function progressPengajian(User $user, int $santriId): array
    {
        $this->pastikanMilikWali($user, $santriId);

        $data = ProgressPengajian::with('bidangPengajian')
            ->where('santri_id', $santriId)
            ->orderBy('bidang_pengajian_id')
            ->get()
            ->map(function ($p) {
                return [
                    'id' => $p->id,
                    'bidang' => optional($p->bidangPengajian)->nama,
                    'posisi' => $p->posisi,
                    'keterangan' => $p->keterangan,
                    'persentase' => $p->persentase,
                    'tanggal_update' => $p->tanggal_update?->format('d M Y'),
                ];
            });

        return [
            'total' => $data->count(),
            'data' => $data->values(),
        ];
    }
}
