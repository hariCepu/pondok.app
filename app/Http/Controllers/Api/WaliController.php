<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\PortalWaliService;
use Illuminate\Http\Request;

/**
 * API Portal Wali Santri.
 *
 * SEMUA endpoint diautentikasi (auth:sanctum) dan
 * dibatasi ke santri milik wali (cek backend di service).
 */
class WaliController extends Controller
{
    public function __construct(private PortalWaliService $portal) {}

    /**
     * Cek apakah user adalah wali.
     */
    private function pastikanWali(Request $request)
    {
        $user = $request->user();

        if (! $user || ! $user->isWali()) {
            abort(403, 'Akses khusus wali santri');
        }

        return $user;
    }

    /**
     * GET /api/wali/anak
     * Daftar anak milik wali.
     */
    public function anak(Request $request)
    {
        $user = $this->pastikanWali($request);

        $anak = $this->portal
            ->santrisUtama($user)
            ->map(fn ($s) => $this->portal->dataAnak($user, $s))
            ->values();

        return response()->json([
            'success' => true,
            'data' => $anak,
        ]);
    }

    /**
     * GET /api/wali/anak/{santri}/dashboard
     * Dashboard per anak: info, kehadiran, timeline, notifikasi.
     */
    public function dashboard(Request $request, int $santri)
    {
        $user = $this->pastikanWali($request);

        $data = $this->portal->dataDashboard($user, $santri);

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    /**
     * GET /api/wali/anak/{santri}/timeline?tanggal=2026-08-29
     */
    public function timeline(Request $request, int $santri)
    {
        $user = $this->pastikanWali($request);

        $tanggal = $request->query('tanggal');

        $data = $this->portal->timeline($user, $santri, $tanggal);

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    /**
     * GET /api/wali/anak/{santri}/laporan-kehadiran
     *   ?periode=harian|mingguan|bulanan
     *   &tanggal=2026-08-31
     *   &kategori_kegiatan_id=1
     */
    public function laporanKehadiran(Request $request, int $santri)
    {
        $user = $this->pastikanWali($request);

        $data = $this->portal->laporanKehadiran(
            $user,
            $santri,
            $request->query('periode', 'harian'),
            $request->query('tanggal'),
            (int) $request->query('kategori_kegiatan_id', 0),
        );

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    /**
     * GET /api/wali/anak/{santri}/perkembangan?bulan=2026-08
     */
    public function perkembangan(Request $request, int $santri)
    {
        $user = $this->pastikanWali($request);

        $data = $this->portal->perkembangan($user, $santri, $request->query('bulan'));

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    /**
     * GET /api/wali/anak/{santri}/pelanggaran
     */
    public function pelanggaran(Request $request, int $santri)
    {
        $user = $this->pastikanWali($request);

        $data = $this->portal->pelanggaran($user, $santri);

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    /**
     * POST /api/wali/anak/{santri}/izin
     *  body: jenis, tanggal_mulai, tanggal_selesai, alasan
     */
    public function ajukanIzin(Request $request, int $santri)
    {
        $user = $this->pastikanWali($request);

        $validated = $request->validate([
            'jenis' => 'nullable|string|max:255',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'alasan' => 'nullable|string|max:2000',
        ]);

        $izin = $this->portal->ajukanIzin($user, $santri, $validated);

        return response()->json([
            'success' => true,
            'message' => 'Izin berhasil diajukan',
            'data' => [
                'id' => $izin->id,
                'status' => $izin->status,
                'status_label' => $izin->status_label,
            ],
        ], 201);
    }

    /**
     * GET /api/wali/anak/{santri}/izin (riwayat)
     */
    public function daftarIzin(Request $request, int $santri)
    {
        $user = $this->pastikanWali($request);

        $data = $this->portal->daftarIzin($user, $santri);

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    /**
     * GET /api/wali/notifikasi?limit=10
     */
    public function notifikasi(Request $request)
    {
        $user = $this->pastikanWali($request);

        $limit = (int) $request->query('limit', 20);

        $data = $this->portal->notifikasi($user, null, max(1, min(100, $limit)));

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    /**
     * POST /api/wali/notifikasi/{notifikasi}/baca
     */
    public function bacaNotifikasi(Request $request, int $notifikasi)
    {
        $user = $this->pastikanWali($request);

        $this->portal->tandaiDibaca($user, $notifikasi);

        return response()->json([
            'success' => true,
            'message' => 'Notifikasi ditandai dibaca',
        ]);
    }
}
