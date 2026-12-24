
# PondokApp

**Sistem Informasi dan Manajemen Pondok Pesantren**

PondokApp adalah aplikasi berbasis web untuk membantu pengelolaan administrasi, kegiatan, pelayanan santri, dan operasional pondok pesantren dalam satu sistem terintegrasi.

## Fitur dan Modul

### 1. Manajemen Santri dan Pelajar
- Data santri dan pelajar.
- Status dan klasifikasi santri.
- Data kamar dan penempatan santri.
- Monitoring data santri.

### 2. Tamu dan Kunjungan
- Pencatatan data tamu.
- Kunjungan rombongan.
- Booking kunjungan.
- Pencatatan tamu menginap.
- Cetak kartu dan laporan kunjungan.

### 3. Presensi dan Identifikasi
- Presensi kegiatan.
- Pemindaian QR Code.
- Integrasi RFID.
- Pengelolaan perangkat dan log pemindaian.

### 4. Kegiatan dan Pengajian
- Jadwal kegiatan.
- Presensi kegiatan.
- Monitoring kegiatan.
- Progress pengajian.

### 5. Pelayanan Kesehatan (UKP)
- Data pasien.
- Pemeriksaan kesehatan.
- Rawat jalan dan rawat inap.
- Monitoring pasien.
- Pengelolaan obat dan farmasi.
- Mutasi stok obat.
- Rujukan dan laporan kesehatan.

### 6. Kebersihan dan Pertamanan
- Checklist kebersihan.
- Pengelolaan fasilitas dan kelompok kebersihan.
- Kegiatan pertamanan.
- Pengelolaan lokasi dan hasil pertamanan.
- Laporan dan kas kecil.

### 7. Operasional dan Keuangan
- Antrian dan jadwal makan.
- Bengkel dan kendaraan.
- Pencucian kendaraan.
- Kas kecil operasional.

### 8. Portal Wali Santri
- Portal informasi wali.
- Informasi dan monitoring anak.
- Notifikasi wali santri.

## Teknologi

- **Backend:** PHP dan Laravel
- **Admin Panel:** Filament
- **Database:** MySQL atau database lain yang didukung Laravel
- **Frontend:** Blade, JavaScript, CSS
- **Build Assets:** Vite
- **Identifikasi:** QR Code dan RFID

## Persyaratan Sistem

Sebelum instalasi, siapkan:

- PHP sesuai persyaratan versi Laravel pada `composer.json`.
- Composer.
- Database MySQL/MariaDB atau database yang didukung.
- Node.js dan npm.
- Web server seperti Apache atau Nginx.

## Instalasi

Clone repository:

```bash
git clone https://github.com/hariCepu/pondok.app.git
cd pondok.app
```

Instal dependensi PHP:

```bash
composer install
```

Buat file konfigurasi:

```bash
cp .env.example .env
```

Atur konfigurasi database pada `.env`, kemudian jalankan:

```bash
php artisan key:generate
php artisan migrate
```

Instal dependensi frontend:

```bash
npm install
npm run build
```

Jalankan aplikasi untuk pengembangan:

```bash
php artisan serve
```

Buka aplikasi melalui:

```text
http://127.0.0.1:8000
```

> Catatan: Pastikan konfigurasi database dan kebutuhan layanan tambahan sudah disesuaikan sebelum menjalankan aplikasi. Seeder hanya dijalankan jika memang diperlukan dan sudah diperiksa.

## Keamanan

- Jangan mengunggah file `.env` asli ke repository.
- Jangan menyimpan password, token, API key, atau credential di source code.
- Gunakan `.env.example` sebagai template konfigurasi.
- Jangan mengunggah database produksi atau data pribadi santri ke repository publik.

## Repository

GitHub: https://github.com/hariCepu/pondok.app

Branch utama: `main`

## Lisensi

Lisensi dan ketentuan penggunaan proyek ditentukan oleh pemilik repository.
