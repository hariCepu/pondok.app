<?php

/**
 * DAFTAR MENU PANEL /ADMIN (satu sumber kebenaran untuk izin per-user).
 *
 * Setiap entri ter-key dengan nama class Resource/Page Filament.
 * `label` dipakai untuk checkbox "Hak Akses Menu" di form User.
 * `group` hanya untuk pengelompokan tampilan checkbox.
 *
 * Aturan:
 *  - role `admin`  => otomatis akses SEMUA (tidak perlu dicentang).
 *  - role `wali`   => TIDAK boleh masuk /admin (pakai portal /portal).
 *  - role lain (petugas, santri, dsb) => hanya menu yang dicentang
 *    pada kolom `menu_permissions` user tsb.
 */

return [

    'resources' => [
        'SantriResource' => ['label' => 'Santri',                 'group' => 'Data Santri'],
        'KamarSantriResource' => ['label' => 'Kamar Santri',           'group' => 'Data Santri'],
        'KamarResource' => ['label' => 'Kamar',                  'group' => 'Data Santri'],
        'TipeKamarResource' => ['label' => 'Tipe Kamar',             'group' => 'Data Santri'],
        'StatusKamarResource' => ['label' => 'Status Kamar',           'group' => 'Data Santri'],
        'StatusResource' => ['label' => 'Status',                 'group' => 'Data Santri'],
        'PelajarResource' => ['label' => 'Pelajar',                'group' => 'Data Santri'],
        'GuruResource' => ['label' => 'Guru',                   'group' => 'Data Santri'],

        'KegiatanResource' => ['label' => 'Kegiatan',               'group' => 'Kegiatan & Presensi'],
        'KategoriKegiatanResource' => ['label' => 'Kategori Kegiatan',      'group' => 'Kegiatan & Presensi'],
        'JadwalKegiatanResource' => ['label' => 'Jadwal Kegiatan',        'group' => 'Kegiatan & Presensi'],
        'PresensiKegiatanResource' => ['label' => 'Presensi Kegiatan',      'group' => 'Kegiatan & Presensi'],

        'JadwalMakanResource' => ['label' => 'Jadwal Makan',           'group' => 'Makan'],
        'AntrianMakanResource' => ['label' => 'Antrian Makan',          'group' => 'Makan'],

        'PelanggaranResource' => ['label' => 'Pelanggaran',            'group' => 'Pembinaan'],
        'JenisPelanggaranResource' => ['label' => 'Jenis Pelanggaran',      'group' => 'Pembinaan'],
        'PembinaanResource' => ['label' => 'Pembinaan',              'group' => 'Pembinaan'],
        'AturanKafarahResource' => ['label' => 'Aturan Kafarah',         'group' => 'Pembinaan'],

        'KelompokKebersihanResource' => ['label' => 'Kelompok Kebersihan',    'group' => 'Kebersihan'],
        'ChecklistKebersihanResource' => ['label' => 'Checklist Kebersihan',  'group' => 'Kebersihan'],

        'TamuResource' => ['label' => 'Data Kunjungan Tamu',    'group' => 'Tamu'],
        'TamuRombonganResource' => ['label' => 'Penerimaan Tamu',        'group' => 'Tamu'],
        'KategoriTamuResource' => ['label' => 'Kategori Tamu',          'group' => 'Tamu'],
        'BookingKunjunganResource' => ['label' => 'Booking Kunjungan',      'group' => 'Tamu'],
        'QrcodeResource' => ['label' => 'BIKIN QRCODE',           'group' => 'Tamu'],

        'DeviceResource' => ['label' => 'Device',                 'group' => 'Sistem'],
        'DeviceLogResource' => ['label' => 'Device Log',             'group' => 'Sistem'],
        'RfidScanResource' => ['label' => 'RFID Scan',              'group' => 'Sistem'],

        'NotifikasiWaliResource' => ['label' => 'Notifikasi Wali',        'group' => 'Portal Wali'],
        'IzinResource' => ['label' => 'Izin',                   'group' => 'Portal Wali'],

        'BidangPengajianResource' => ['label' => 'Bidang Pengajian',       'group' => 'Pengajian'],
        'ProgressPengajianResource' => ['label' => 'Progress Pengajian',     'group' => 'Pengajian'],

        'UserResource' => ['label' => 'User / Akun',            'group' => 'Sistem'],

        // ===== MODUL UKP / BIDANG KESEHATAN =====
        'UkpUnitResource' => ['label' => 'Unit UKP',                      'group' => 'Bidang Kesehatan'],
        'UkpPasienKesehatanResource' => ['label' => 'Pasien UKP',         'group' => 'Bidang Kesehatan'],
        'UkpPemeriksaanResource' => ['label' => 'Pemeriksaan',            'group' => 'Bidang Kesehatan'],
        'UkpRawatJalanResource' => ['label' => 'Rawat Jalan',             'group' => 'Bidang Kesehatan'],
        'UkpKamarResource' => ['label' => 'Kamar & Bed UKP',              'group' => 'Bidang Kesehatan'],
        'UkpRawatInapResource' => ['label' => 'Rawat Inap',               'group' => 'Bidang Kesehatan'],
        'UkpMonitoringInapResource' => ['label' => 'Monitoring Rawat Inap', 'group' => 'Bidang Kesehatan'],
        'UkpRujukanResource' => ['label' => 'Rujukan Rumah Sakit',        'group' => 'Bidang Kesehatan'],
        'UkpEventKesehatanResource' => ['label' => 'Kesehatan Event',     'group' => 'Bidang Kesehatan'],
        'UkpPasienEventResource' => ['label' => 'Pasien Event',           'group' => 'Bidang Kesehatan'],
        'UkpObatResource' => ['label' => 'Master Obat',                   'group' => 'Bidang Kesehatan'],
        'UkpObatMasukResource' => ['label' => 'Obat Masuk',               'group' => 'Bidang Kesehatan'],
        'UkpTransferObatResource' => ['label' => 'Transfer Obat',         'group' => 'Bidang Kesehatan'],
        'UkpStockMovementResource' => ['label' => 'Histori Stok',         'group' => 'Bidang Kesehatan'],
        'UkpAuditLogResource' => ['label' => 'Audit Kesehatan',           'group' => 'Bidang Kesehatan'],
        'UkpJenisPasienResource' => ['label' => 'Jenis Pasien',           'group' => 'Bidang Kesehatan'],
        'PetugasKesehatanResource' => ['label' => 'Petugas Kesehatan',    'group' => 'Bidang Kesehatan'],
        'UkpKasKecilResource' => ['label' => 'Kas Kecil',                 'group' => 'Bidang Kesehatan'],

        'PosisiGuruResource' => ['label' => 'Posisi / Koordinator',       'group' => 'Data Santri'],
        'PosisiPengurusResource' => ['label' => 'Posisi Pengurus',        'group' => 'Data Santri'],
        'KlasifikasiSantriResource' => ['label' => 'Klasifikasi Santri',  'group' => 'Data Santri'],

        // ===== MODUL BENGKEL & SOPIR =====
        'KendaraanResource' => ['label' => 'Kendaraan',                     'group' => 'Bidang Bengkel & Sopir'],
        'JenisPerbaikanResource' => ['label' => 'Jenis Perbaikan',          'group' => 'Bidang Bengkel & Sopir'],
        'PerbengkelanResource' => ['label' => 'Perbengkelan',               'group' => 'Bidang Bengkel & Sopir'],
        'KegiatanSopirResource' => ['label' => 'Kegiatan Sopir',            'group' => 'Bidang Bengkel & Sopir'],
        'PemakaianKendaraanResource' => ['label' => 'Pemakaian Kendaraan',  'group' => 'Bidang Bengkel & Sopir'],
        'PencucianKendaraanResource' => ['label' => 'Pencucian Kendaraan',  'group' => 'Bidang Bengkel & Sopir'],
        'BjsKasKecilResource' => ['label' => 'Kas Kecil Bengkel',          'group' => 'Bidang Bengkel & Sopir'],

        // ===== MODUL PERTAMANAN & GREEN HOUSE =====
        'PertamananLokasiResource' => ['label' => 'Lokasi Pertamanan',               'group' => 'Bidang Pertamanan & Green House'],
        'PertamananKegiatanResource' => ['label' => 'Kegiatan Pertamanan',            'group' => 'Bidang Pertamanan & Green House'],
        'PertamananHasilResource' => ['label' => 'Hasil Green House',                'group' => 'Bidang Pertamanan & Green House'],
        'PertamananKasKecilResource' => ['label' => 'Kas Kecil Pertamanan',           'group' => 'Bidang Pertamanan & Green House'],
    ],

    'pages' => [
        'MonitoringSantri' => ['label' => 'Monitoring Santri',      'group' => 'Kegiatan & Presensi'],
        'ScanPresensiKegiatan' => ['label' => 'Scan Kegiatan',          'group' => 'Kegiatan & Presensi'],
        'LaporanDataSantri' => ['label' => 'Laporan Data Santri',    'group' => 'Data Santri'],
        'PengaturanMonitoring' => ['label' => 'Pengaturan Monitoring',  'group' => 'Sistem'],
        'PengaturanPortalWali' => ['label' => 'Pengaturan Portal Wali', 'group' => 'Portal Wali'],
        'DashboardKesehatan' => ['label' => 'Dashboard Kesehatan',        'group' => 'Bidang Kesehatan'],
        'MonitoringStokKadaluarsa' => ['label' => 'Monitoring Stok & Kadaluarsa', 'group' => 'Bidang Kesehatan'],
        'LaporanUKP' => ['label' => 'Laporan Kesehatan UKP',              'group' => 'Bidang Kesehatan'],
        'DashboardBengkelSopir' => ['label' => 'Dashboard Bengkel & Sopir', 'group' => 'Bidang Bengkel & Sopir'],
        'LaporanBengkelSopir' => ['label' => 'Laporan Bengkel & Sopir',     'group' => 'Bidang Bengkel & Sopir'],
        'DashboardKamarTamu' => ['label' => 'Dashboard Kamar Tamu', 'group' => 'Tamu'],
        'LaporanKamarTerisi' => ['label' => 'Laporan Kamar Terisi Tamu', 'group' => 'Tamu'],
        'DashboardPertamanan' => ['label' => 'Dashboard Pertamanan & Green House', 'group' => 'Bidang Pertamanan & Green House'],
        'LaporanPertamanan' => ['label' => 'Laporan Pertamanan & Green House',     'group' => 'Bidang Pertamanan & Green House'],
    ],

    /**
     * Kunci menu yang hanya boleh diakses admin (tidak akan ditawarkan
     * di checkbox untuk role lain sebagai langkah pengaman ekstra).
     */
    'admin_only' => [
        'UserResource',
        'PengaturanMonitoring',
        'PengaturanPortalWali',
        'DeviceResource',
        'DeviceLogResource',
        'RfidScanResource',
        'PelajarResource',
        'StatusResource',
        'StatusKamarResource',
        'TipeKamarResource',
        'KategoriKegiatanResource',
        'KategoriTamuResource',
        'JenisPelanggaranResource',
        'AturanKafarahResource',
        'NotifikasiWaliResource',
        'UkpUnitResource',
        'UkpAuditLogResource',
        'PosisiGuruResource',
        'PosisiPengurusResource',
        'KlasifikasiSantriResource',
        'JenisPerbaikanResource',
    ],
];
