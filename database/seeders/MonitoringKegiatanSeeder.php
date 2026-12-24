<?php

namespace Database\Seeders;

use App\Models\AturanKafarah;
use App\Models\Guru;
use App\Models\JadwalKegiatan;
use App\Models\JenisPelanggaran;
use App\Models\KategoriKegiatan;
use App\Models\Kegiatan;
use App\Models\Pengaturan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MonitoringKegiatanSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->seedKategori();
        $this->seedKegiatan();
        $this->seedGuru();
        $this->seedJadwal();
        $this->seedJenisPelanggaran();
        $this->seedAturanKafarah();
        $this->seedPengaturan();
    }

    protected function seedKategori(): void
    {
        $kategori = [
            'Ibadah',
            'Pendidikan / Belajar',
            'Kegiatan Pondok',
            'Olahraga & Kesehatan',
            'Kebersihan',
            'Lainnya',
        ];

        foreach ($kategori as $nama) {
            KategoriKegiatan::firstOrCreate(['nama' => $nama]);
        }
    }

    protected function seedKegiatan(): void
    {
        $kategori = KategoriKegiatan::all()->keyBy('nama');

        $kegiatan = [
            ['Sholat Subuh', 'Ibadah', 'ibadah', 'Masjid', true],
            ['Sholat Dzuhur', 'Ibadah', 'ibadah', 'Masjid', true],
            ['Sholat Ashar', 'Ibadah', 'ibadah', 'Masjid', true],
            ['Sholat Maghrib', 'Ibadah', 'ibadah', 'Masjid', true],
            ['Sholat Isya', 'Ibadah', 'ibadah', 'Masjid', true],
            ['Sholat Sunnah', 'Ibadah', 'ibadah', 'Masjid', false],
            ['Tahfidz Al-Qur`an', 'Ibadah', 'ibadah', 'Ruang Tahfidz', true],
            ['Kajian Kitab', 'Ibadah', 'ibadah', 'Aula', true],
            ['Diniyah', 'Pendidikan / Belajar', 'belajar', 'Kelas Diniyah', true],
            ['Matematika', 'Pendidikan / Belajar', 'belajar', 'Kelas', true],
            ['Bahasa Indonesia', 'Pendidikan / Belajar', 'belajar', 'Kelas', true],
            ['Bahasa Arab', 'Pendidikan / Belajar', 'belajar', 'Kelas', true],
            ['Bahasa Inggris', 'Pendidikan / Belajar', 'belajar', 'Kelas', true],
            ['Belajar Malam', 'Pendidikan / Belajar', 'belajar', 'Perpustakaan', true],
            ['Olahraga', 'Olahraga & Kesehatan', 'olahraga', 'Lapangan', false],
            ['Senam Pagi', 'Olahraga & Kesehatan', 'olahraga', 'Lapangan', true],
            ['Kebersihan', 'Kebersihan', 'kegiatan', 'Lingkungan Pondok', true],
            ['Kerja Bakti', 'Kegiatan Pondok', 'kegiatan', 'Lingkungan Pondok', false],
            ['Makan', 'Kegiatan Pondok', 'kegiatan', 'Dapur / Gedung Makan', true],
        ];

        foreach ($kegiatan as [$nama, $kat, $jenis, $lokasi, $wajib]) {
            Kegiatan::firstOrCreate(
                ['nama' => $nama],
                [
                    'kategori_kegiatan_id' => $kategori->get($kat)?->id,
                    'jenis' => $jenis,
                    'lokasi' => $lokasi,
                    'wajib' => $wajib,
                    'aktif' => true,
                ]
            );
        }
    }

    protected function seedGuru(): void
    {
        $guru = [
            ['Ustadz Ahmad Fauzi', 'Pembina / Ustadz', '081234567801'],
            ['Ustadz Muhammad Rizal', 'Pengajar Diniyah', '081234567802'],
            ['Ustadz Abdullah Hakim', 'Pengajar Tahfidz', '081234567803'],
            ['Ustadzah Siti Aminah', 'Pengajar Bahasa', '081234567804'],
            ['Ustadz Hasan Basri', 'Pembina Kebersihan', '081234567805'],
            ['Ustadz Ridwan Kamil', 'Pengajar Matematika', '081234567806'],
        ];

        foreach ($guru as [$nama, $jabatan, $telepon]) {
            Guru::firstOrCreate(['nama' => $nama], ['jabatan' => $jabatan, 'telepon' => $telepon]);
        }
    }

    protected function seedJadwal(): void
    {
        $hari = ['senin', 'selasa', 'rabu', 'kamis', 'jumat'];

        $jadwal = [
            // [hari, nama_kegiatan, jam_mulai, jam_selesai, toleransi_menit]
            ['Sholat Subuh', '04:30', '05:00', 10],
            ['Senam Pagi', '05:45', '06:15', 5],
            ['Sholat Dzuhur', '12:00', '12:30', 10],
            ['Sholat Ashar', '15:00', '15:30', 10],
            ['Sholat Maghrib', '18:00', '18:30', 10],
            ['Sholat Isya', '19:00', '19:45', 10],
            ['Tahfidz Al-Qur`an', '20:00', '21:00', 15],
            ['Belajar Malam', '21:00', '22:00', 15],
        ];

        foreach ($hari as $h) {
            foreach ($jadwal as [$nama, $mulai, $selesai, $toleransi]) {
                $kegiatan = Kegiatan::where('nama', $nama)->first();
                if (! $kegiatan) {
                    continue;
                }

                JadwalKegiatan::firstOrCreate(
                    [
                        'kegiatan_id' => $kegiatan->id,
                        'hari' => $h,
                        'jam_mulai' => $mulai,
                        'jam_selesai' => $selesai,
                    ],
                    [
                        'lokasi' => $kegiatan->lokasi,
                        'toleransi_menit' => $toleransi,
                        'aktif' => true,
                    ]
                );
            }
        }

        // Jadwal Diniyah (belajar pagi) — hanya hari Senin-Jumat
        $diniyah = Kegiatan::where('nama', 'Diniyah')->first();
        if ($diniyah) {
            foreach ($hari as $h) {
                JadwalKegiatan::firstOrCreate(
                    [
                        'kegiatan_id' => $diniyah->id,
                        'hari' => $h,
                        'jam_mulai' => '08:00',
                        'jam_selesai' => '11:00',
                    ],
                    ['lokasi' => $diniyah->lokasi, 'toleransi_menit' => 15, 'aktif' => true]
                );
            }
        }
    }

    protected function seedJenisPelanggaran(): void
    {
        $pelanggaran = [
            ['Terlambat Sholat Berjamaah', 'Ibadah', 'ringan', 5, 'Meninggalkan/telat sholat berjamaah tanpa uzur'],
            ['Meninggalkan Sholat', 'Ibadah', 'berat', 25, 'Meninggalkan sholat wajib tanpa uzur syar\'i'],
            ['Terlambat Belajar / Diniyah', 'Kedisiplinan', 'ringan', 5, 'Datang terlambat pada jam pelajaran'],
            ['Membolos Kegiatan', 'Kedisiplinan', 'sedang', 15, 'Tidak mengikuti kegiatan tanpa izin'],
            ['Keluar Tanpa Izin', 'Kedisiplinan', 'berat', 20, 'Meninggalkan area pondok tanpa izin'],
            ['Melanggar Aturan Kamar', 'Kedisiplinan', 'ringan', 5, 'Melanggar tata tertib kamar'],
            ['Berbohong', 'Akhlak', 'sedang', 15, 'Memberi keterangan yang tidak benar'],
            ['Berkata Kasar', 'Akhlak', 'sedang', 10, 'Menggunakan kata-kata kasar/kotor'],
            ['Merusak Fasilitas', 'Kedisiplinan', 'berat', 30, 'Merusak fasilitas pondok dengan sengaja'],
            ['Terlambat Kembali dari Libur', 'Kedisiplinan', 'sedang', 15, 'Kembali ke pondok melebihi batas waktu'],
        ];

        foreach ($pelanggaran as [$nama, $kategori, $tingkat, $poin, $ket]) {
            JenisPelanggaran::firstOrCreate(
                ['nama' => $nama],
                ['kategori' => $kategori, 'tingkat' => $tingkat, 'poin' => $poin, 'keterangan' => $ket]
            );
        }
    }

    protected function seedAturanKafarah(): void
    {
        $aturan = [
            ['Terlambat Sholat Berjamaah', 'Membaca istighfar dan menghafal 1 hadits', 'Menghafal 1 hadits', null],
            ['Meninggalkan Sholat', 'Mengqadha sholat dan menyetor hafalan', 'Istighfar + menghafal 1 juz', null],
            ['Terlambat Belajar / Diniyah', 'Membaca istighfar dan menulis 10 kosakata', 'Menulis 10 kosakata', null],
            ['Membolos Kegiatan', 'Menambah kewajiban piket kebersihan 1 minggu', 'Piket kebersihan 1 minggu', null],
            ['Keluar Tanpa Izin', 'Ditahan di pondok dan pembinaan khusus', 'Pembinaan khusus oleh pembina', null],
            ['Berbohong', 'Membaca istighfar dan menghafal dalil kejujuran', 'Menghafal dalil', null],
            ['Berkata Kasar', 'Membaca istighfar 100x dan menulis taubat', 'Istighfar 100x', null],
            ['Merusak Fasilitas', 'Mengganti kerusakan dan pembinaan khusus', 'Ganti rugi + pembinaan khusus', null],
            ['Terlambat Kembali dari Libur', 'Menambah kewajiban piket kebersihan 3 hari', 'Piket kebersihan 3 hari', null],
        ];

        foreach ($aturan as [$jenis, $konsekuensi, $bentuk, $batas]) {
            $jp = JenisPelanggaran::where('nama', $jenis)->first();
            if ($jp) {
                AturanKafarah::firstOrCreate(
                    ['jenis_pelanggaran_id' => $jp->id],
                    [
                        'konsekuensi' => $konsekuensi,
                        'bentuk_pembinaan' => $bentuk,
                        'poin_batas' => $batas,
                        'aktif' => true,
                    ]
                );
            }
        }
    }

    protected function seedPengaturan(): void
    {
        $pengaturan = [
            // Ambang "Santri Perlu Perhatian" (dapat dikonfigurasi)
            'monitoring_ambang_absensi' => 3,
            'monitoring_ambang_pelanggaran' => 2,
            'monitoring_hari_terakhir' => 7,
        ];

        foreach ($pengaturan as $key => $value) {
            Pengaturan::firstOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
