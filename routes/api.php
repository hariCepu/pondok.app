<?php

use App\Http\Controllers\Api\WaliController;
use App\Models\AntrianMakan;
use App\Models\Device;
use App\Models\JadwalMakan;
use App\Models\RfidLog;
use App\Models\Santri;
use App\Models\User;
use App\Services\PresensiKegiatanScanner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| TEST API
|--------------------------------------------------------------------------
*/

Route::get('/test', function () {

    return response()->json([

        'success' => true,

        'message' => 'API PondokApp berjalan',

        'time' => now(),

    ]);

});

/*
|--------------------------------------------------------------------------
| LOGIN
|--------------------------------------------------------------------------
*/

Route::post('/login', function (Request $request) {

    /*
    |--------------------------------------------------------------------------
    | VALIDASI
    |--------------------------------------------------------------------------
    */

    $request->validate([

        'email' => 'required|email',

        'password' => 'required',

    ]);

    /*
    |--------------------------------------------------------------------------
    | CEK USER
    |--------------------------------------------------------------------------
    */

    $user = User::where(
        'email',
        $request->email
    )->first();

    /*
    |--------------------------------------------------------------------------
    | LOGIN GAGAL
    |--------------------------------------------------------------------------
    */

    if (
        ! $user ||
        ! Hash::check(
            $request->password,
            $user->password
        )
    ) {

        return response()->json([

            'success' => false,

            'message' => 'Email atau password salah',

        ], 401);
    }

    /*
    |--------------------------------------------------------------------------
    | TOKEN
    |--------------------------------------------------------------------------
    */

    $token = $user
        ->createToken('mobile')
        ->plainTextToken;

    /*
    |--------------------------------------------------------------------------
    | RESPONSE
    |--------------------------------------------------------------------------
    */

    return response()->json([

        'success' => true,

        'message' => 'Login berhasil',

        'token' => $token,

        'user' => $user,

    ]);

});

/*
|--------------------------------------------------------------------------
| PROFILE
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->get('/profile', function (Request $request) {

    return response()->json([

        'success' => true,

        'user' => $request->user(),

    ]);

});

/*
|--------------------------------------------------------------------------
| RFID SCAN API
|--------------------------------------------------------------------------
|
| Endpoint dari device RFID WIFI
|
| POST /api/rfid-scan
|
*/

Route::post('/rfid-scan', function (Request $request) {

    /*
    |--------------------------------------------------------------------------
    | VALIDASI
    |--------------------------------------------------------------------------
    */

    $request->validate([

        'device_code' => 'required',

        'uid' => 'required',

    ]);

    /*
    |--------------------------------------------------------------------------
    | CEK DEVICE
    |--------------------------------------------------------------------------
    */

    $device = Device::where(
        'device_code',
        $request->device_code
    )->first();

    /*
    |--------------------------------------------------------------------------
    | DEVICE TIDAK DITEMUKAN
    |--------------------------------------------------------------------------
    */

    if (! $device) {

        return response()->json([

            'success' => false,

            'message' => 'Device tidak ditemukan',

        ], 404);
    }

    /*
    |--------------------------------------------------------------------------
    | DEVICE NONAKTIF
    |--------------------------------------------------------------------------
    */

    if (! $device->is_active) {

        return response()->json([

            'success' => false,

            'message' => 'Device nonaktif',

        ], 403);
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE DEVICE STATUS
    |--------------------------------------------------------------------------
    */

    $device->update([

        'last_seen_at' => now(),

        'ip_address' => $request->ip(),

    ]);

    /*
    |--------------------------------------------------------------------------
    | CARI SANTRI BERDASARKAN RFID
    |--------------------------------------------------------------------------
    */

    $santri = Santri::where(
        'rfid',
        $request->uid
    )->first();

    /*
    |--------------------------------------------------------------------------
    | RFID TIDAK TERDAFTAR
    |--------------------------------------------------------------------------
    */

    if (! $santri) {

        $log = RfidLog::create([

            'device_code' => $request->device_code,

            'uid' => $request->uid,

            'status' => 'unknown',

            'description' => 'RFID tidak terdaftar',

        ]);

        return response()->json([

            'success' => false,

            'message' => 'RFID tidak terdaftar',

        ], 404);
    }

    /*
    |--------------------------------------------------------------------------
    | RFID NONAKTIF
    |--------------------------------------------------------------------------
    */

    if ($santri->rfid_status !== 'aktif') {

        $log = RfidLog::create([

            'device_code' => $request->device_code,

            'uid' => $request->uid,

            'santri_id' => $santri->id,

            'status' => 'blocked',

            'description' => 'RFID nonaktif',

        ]);

        return response()->json([

            'success' => false,

            'message' => 'RFID nonaktif',

        ], 403);
    }

    /*
    |--------------------------------------------------------------------------
    | ANTI DOUBLE SCAN
    |--------------------------------------------------------------------------
    */

    $doubleScan = RfidLog::where(
        'uid',
        $request->uid
    )
        ->where(
            'created_at',
            '>=',
            now()->subSeconds(5)
        )
        ->exists();

    if ($doubleScan) {

        return response()->json([

            'success' => false,

            'message' => 'RFID sudah discan',

        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN RFID LOG
    |--------------------------------------------------------------------------
    */

    $log = RfidLog::create([

        'device_code' => $request->device_code,

        'uid' => $request->uid,

        'santri_id' => $santri->id,

        'status' => 'success',

        'description' => 'RFID valid',

    ]);

    /*
    |--------------------------------------------------------------------------
    | PRESENSI KEGIATAN OTOMATIS
    |--------------------------------------------------------------------------
    |
    | Saat santri tap kartu, catat presensi kegiatan berdasarkan
    | hari & jam sekarang (jadwal kegiatan yang sedang berlangsung).
    |
    */

    $presensiResult = (new PresensiKegiatanScanner)
        ->record($santri, now(), 'rfid');

    /*
    |--------------------------------------------------------------------------
    | OPTIONAL FORWARD SERVER
    |--------------------------------------------------------------------------
    |
    | Uncomment jika perlu kirim ke server lain
    |
    */

    /*
    try {

        Http::post(
            'https://server-lain.com/api/rfid',
            [
                'device_code' => $request->device_code,
                'uid' => $request->uid,
            ]
        );

    } catch (\Exception $e) {

        // optional log

    }
    */

    /*
    |--------------------------------------------------------------------------
    | RESPONSE
    |--------------------------------------------------------------------------
    */

    return response()->json([

        'success' => true,

        'message' => 'RFID diterima',

        'santri' => [

            'id' => $santri->id,

            'nis' => $santri->nis,

            'nama' => $santri->nama,

            'asal' => $santri->asal,

        ],

        'device' => [

            'device_code' => $device->device_code,

            'name' => $device->name,

            'ip_address' => $device->ip_address,

        ],

        'presensi_kegiatan' => [
            'success' => $presensiResult['success'],
            'message' => $presensiResult['message'],
        ],

        'scan_time' => now(),

    ]);

});

/*
|--------------------------------------------------------------------------
| PRESENSI KEGIATAN SCAN API
|--------------------------------------------------------------------------
|
| Scan barcode / QR santri untuk presensi kegiatan otomatis
| (menentukan kegiatan aktif dari hari & jam sekarang)
|
| POST /api/presensi-kegiatan/scan
|   body: value (rfid atau qrcode santri), metode (opsional: qrcode|rfid)
|
*/

Route::post('/presensi-kegiatan/scan', function (Request $request) {

    $request->validate([
        'value' => 'required',
        'metode' => 'nullable|in:qrcode,rfid,manual',
    ]);

    $metode = $request->metode ?? 'qrcode';

    $santri = Santri::where(function ($q) use ($request) {
        $q->where('rfid', $request->value)->orWhere('qrcode', $request->value);
    })
        ->where('aktif', true)
        ->first();

    if (! $santri) {
        return response()->json([
            'success' => false,
            'message' => 'QR / RFID tidak terdaftar',
        ], 404);
    }

    $scanner = new PresensiKegiatanScanner;
    $result = $scanner->record($santri, now(), $metode);

    if (! $result['success']) {
        return response()->json([
            'success' => false,
            'message' => $result['message'],
        ], 422);
    }

    $presensi = $result['presensi'];

    return response()->json([
        'success' => true,
        'message' => 'Presensi kegiatan tercatat',
        'santri' => [
            'id' => $santri->id,
            'nis' => $santri->nis,
            'nama' => $santri->nama,
        ],
        'presensi' => [
            'jadwal_kegiatan_id' => $presensi->jadwal_kegiatan_id,
            'kegiatan' => optional($presensi->kegiatan)->nama,
            'tanggal' => $presensi->tanggal->format('Y-m-d'),
            'jam_presensi' => $presensi->jam_presensi,
            'status' => $presensi->status,
            'status_label' => $presensi->status_label,
            'metode' => $presensi->metode,
        ],
        'scan_time' => now(),
    ]);

});

/*
|--------------------------------------------------------------------------
| RFID LOGS
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->get('/rfid-logs', function () {

    $logs = RfidLog::with('santri')
        ->latest()
        ->limit(100)
        ->get();

    return response()->json([

        'success' => true,

        'data' => $logs,

    ]);

});

/*
|--------------------------------------------------------------------------
| DEVICES
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->get('/devices', function () {

    $devices = Device::latest()->get();

    return response()->json([

        'success' => true,

        'data' => $devices,

    ]);

});

/*
|--------------------------------------------------------------------------
| REKAP MAKAN HARI INI
|--------------------------------------------------------------------------
*/

Route::get('/antrian-makan/rekap', function (Request $request) {

    $query = AntrianMakan::whereDate('scanned_at', now()->format('Y-m-d'));

    if ($request->jadwal_makan_id) {
        $query->where('jadwal_makan_id', $request->jadwal_makan_id);
    }

    $all = $query->get();

    return response()->json([
        'success' => true,
        'data' => [
            'santri' => $all->where('kategori', 'santri')->count(),
            'pengurus' => $all->where('kategori', 'pengurus')->count(),
            'tamu_umum' => $all->where('kategori', 'tamu_umum')->count(),
            'tamu_vvip' => $all->where('kategori', 'tamu_vvip')->count(),
            'total' => $all->count(),
        ],
    ]);

});

/*
|--------------------------------------------------------------------------
| GET AKTIF JADWAL MAKAN
|--------------------------------------------------------------------------
*/

Route::get('/jadwal-makan-aktif', function () {

    $jadwals = JadwalMakan::where('is_active', true)->get();

    return response()->json([
        'success' => true,
        'data' => $jadwals,
    ]);

});

/*
|--------------------------------------------------------------------------
| SCAN MAKAN
|--------------------------------------------------------------------------
*/

Route::post('/antrian-makan/scan', function (Request $request) {

    $request->validate([
        'value' => 'required',
        'jadwal_makan_id' => 'required|exists:jadwal_makans,id',
    ]);

    $jadwal = JadwalMakan::find($request->jadwal_makan_id);
    if (! $jadwal || ! $jadwal->is_active) {
        return response()->json(['success' => false, 'message' => 'Jadwal tidak aktif'], 400);
    }

    $santri = Santri::where(function ($q) use ($request) {
        $q->where('qrcode', $request->value)->orWhere('rfid', $request->value);
    })->where('aktif', true)->first();

    if ($santri) {
        $kategori = 'santri';
        $nama = $santri->nama;
        $santriId = $santri->id;
        $tamuId = null;
        $qrcode = $santri->qrcode;
        $rfid = $santri->rfid;
    } else {
        $tamu = Tamu::where(function ($q) use ($request) {
            $q->where('qrcode', $request->value)->orWhere('nomor_rfid', $request->value);
        })->first();

        if (! $tamu) {
            return response()->json(['success' => false, 'message' => 'QR/RFID tidak ditemukan'], 404);
        }

        $isVvip = $tamu->kategoriTamu && stripos($tamu->kategoriTamu->nama, 'vip') !== false;
        $kategori = $isVvip ? 'tamu_vvip' : 'tamu_umum';
        $nama = $tamu->nama_tamu;
        $santriId = null;
        $tamuId = $tamu->id;
        $qrcode = $tamu->qrcode;
        $rfid = $tamu->nomor_rfid;
    }

    $exists = AntrianMakan::where('jadwal_makan_id', $request->jadwal_makan_id)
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
        return response()->json(['success' => false, 'message' => "$nama sudah tercatat makan"], 409);
    }

    $antrian = AntrianMakan::create([
        'jadwal_makan_id' => $request->jadwal_makan_id,
        'kategori' => $kategori,
        'santri_id' => $santriId,
        'tamu_id' => $tamuId,
        'nama' => $nama,
        'qrcode' => $qrcode,
        'nomor_rfid' => $rfid,
        'scanned_at' => now(),
    ]);

    $total = AntrianMakan::where('jadwal_makan_id', $request->jadwal_makan_id)
        ->whereDate('scanned_at', now()->format('Y-m-d'))
        ->count();

    return response()->json([
        'success' => true,
        'message' => "$nama — tercatat makan",
        'data' => [
            'id' => $antrian->id,
            'nama' => $nama,
            'kategori' => $kategori,
            'jadwal' => $jadwal->nama,
            'total_hari_ini' => $total,
        ],
    ]);

});

/*
|--------------------------------------------------------------------------
| DEVICE HEARTBEAT
|--------------------------------------------------------------------------
|
| Digunakan device untuk ping online
|
*/

Route::post('/device-heartbeat', function (Request $request) {

    $request->validate([

        'device_code' => 'required',

    ]);

    $device = Device::where(
        'device_code',
        $request->device_code
    )->first();

    if (! $device) {

        return response()->json([

            'success' => false,

            'message' => 'Device tidak ditemukan',

        ], 404);
    }

    $device->update([

        'last_seen_at' => now(),

        'ip_address' => $request->ip(),

    ]);

    return response()->json([

        'success' => true,

        'message' => 'Heartbeat diterima',

    ]);

});

/*
|--------------------------------------------------------------------------
| PORTAL WALI SANTRI
|--------------------------------------------------------------------------
*/

Route::prefix('wali')->middleware('auth:sanctum')->group(function () {
    Route::get('/anak', [WaliController::class, 'anak']);
    Route::get('/anak/{santri}/dashboard', [WaliController::class, 'dashboard'])->whereNumber('santri');
    Route::get('/anak/{santri}/timeline', [WaliController::class, 'timeline'])->whereNumber('santri');
    Route::get('/anak/{santri}/laporan-kehadiran', [WaliController::class, 'laporanKehadiran'])->whereNumber('santri');
    Route::get('/anak/{santri}/perkembangan', [WaliController::class, 'perkembangan'])->whereNumber('santri');
    Route::get('/anak/{santri}/pelanggaran', [WaliController::class, 'pelanggaran'])->whereNumber('santri');
    Route::post('/anak/{santri}/izin', [WaliController::class, 'ajukanIzin'])->whereNumber('santri');
    Route::get('/anak/{santri}/izin', [WaliController::class, 'daftarIzin'])->whereNumber('santri');
    Route::get('/notifikasi', [WaliController::class, 'notifikasi']);
    Route::post('/notifikasi/{notifikasi}/baca', [WaliController::class, 'bacaNotifikasi'])->whereNumber('notifikasi');
});
