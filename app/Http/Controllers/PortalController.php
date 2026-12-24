<?php

namespace App\Http\Controllers;

use App\Models\KategoriKegiatan;
use App\Models\Pengaturan;
use App\Services\PortalWaliService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Portal Web Wali Santri (session-based).
 *
 * SEMUA data dibatasi ke relasi wali -> santri oleh PortalWaliService.
 * Login memakai session guard default ('web') dari model User.
 */
class PortalController extends Controller
{
    public function __construct(private PortalWaliService $portal) {}

    /**
     * GET /portal/login — form login wali.
     */
    public function formLogin()
    {
        if (Auth::check()) {
            return redirect()->route('portal.index');
        }

        return view('portal.login');
    }

    /**
     * POST /portal/login — proses login wali (session).
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Email atau password salah.'])
                ->withInput();
        }

        $user = Auth::user();

        if (! $user->isWali()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withErrors(['email' => 'Akun ini bukan akun wali santri.']);
        }

        $request->session()->regenerate();

        return redirect()->route('portal.index');
    }

    /**
     * GET /portal — daftar anak milik wali (selamat datang).
     */
    public function index()
    {
        $user = Auth::user();

        $anak = $this->portal
            ->santrisUtama($user)
            ->map(fn ($s) => $this->portal->dataAnak($user, $s))
            ->values();

        return view('portal.index', [
            'user' => $user,
            'anak' => $anak,
            'siteTitle' => Pengaturan::getValue('site_title', 'PONDMOK'),
        ]);
    }

    /**
     * GET /portal/anak/{santri} — dashboard per anak.
     * ?tab=dashboard|timeline|laporan|perkembangan|pelanggaran|izin
     * &tanggal / &bulan / &periode / &kategori_kegiatan_id
     */
    public function anak(Request $request, int $santri)
    {
        $user = Auth::user();

        $this->portal->pastikanMilikWali($user, $santri);

        $anak = $this->portal->dataAnak($user, $this->portal->santrisUtama($user, $santri));

        $tab = $request->query('tab', 'dashboard');
        $tanggal = $request->query('tanggal');
        $bulan = $request->query('bulan');

        $dashboard = null;
        $timeline = null;
        $laporan = null;
        $perkembangan = null;
        $pelanggaran = null;
        $izins = null;
        $pengajian = null;
        $notifikasi = null;
        $kategoriKegiatan = null;

        switch ($tab) {
            case 'timeline':
                $timeline = $this->portal->timeline($user, $santri, $tanggal);
                break;

            case 'laporan':
                $periode = $request->query('periode', 'harian');
                $laporan = $this->portal->laporanKehadiran(
                    $user,
                    $santri,
                    $periode,
                    $tanggal,
                    (int) $request->query('kategori_kegiatan_id', 0),
                );
                $kategoriKegiatan = KategoriKegiatan::orderBy('nama')->get();
                break;

            case 'perkembangan':
                $perkembangan = $this->portal->perkembangan($user, $santri, $bulan);
                break;

            case 'pelanggaran':
                $pelanggaran = $this->portal->pelanggaran($user, $santri);
                break;

            case 'izin':
                $izins = $this->portal->daftarIzin($user, $santri);
                break;

            case 'pengajian':
                $pengajian = $this->portal->progressPengajian($user, $santri);
                break;

            default:
                $dashboard = $this->portal->dataDashboard($user, $santri);
                $notifikasi = $this->portal->notifikasi($user, $santri, 5);
                $tab = 'dashboard';
        }

        return view('portal.anak', [
            'user' => $user,
            'anak' => $anak,
            'tab' => $tab,
            'tanggal' => $tanggal,
            'bulan' => $bulan,
            'dashboard' => $dashboard,
            'timeline' => $timeline,
            'laporan' => $laporan,
            'perkembangan' => $perkembangan,
            'pelanggaran' => $pelanggaran,
            'izins' => $izins,
            'pengajian' => $pengajian,
            'notifikasi' => $notifikasi,
            'kategoriKegiatan' => $kategoriKegiatan,
        ]);
    }

    /**
     * POST /portal/anak/{santri}/izin — ajukan izin.
     */
    public function ajukanIzin(Request $request, int $santri)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'jenis' => 'nullable|string|max:255',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'alasan' => 'nullable|string|max:2000',
        ]);

        $this->portal->ajukanIzin($user, $santri, $validated);

        return redirect()
            ->route('portal.anak', ['santri' => $santri, 'tab' => 'izin'])
            ->with('success', 'Izin berhasil diajukan.');
    }

    /**
     * POST /portal/notifikasi/{notifikasi}/baca
     */
    public function bacaNotifikasi(Request $request, int $notifikasi)
    {
        $this->portal->tandaiDibaca(Auth::user(), $notifikasi);

        return back();
    }

    /**
     * POST /portal/logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('portal.login');
    }
}
