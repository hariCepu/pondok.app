<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Sistem Monitoring Kegiatan Santri
     * - Semua tabel baru (tidak menghapus/mengubah tabel lama).
     */
    public function up(): void
    {
        // =========================================================
        // 1. MASTER KATEGORI KEGIATAN (fleksibel, bisa ditambah admin)
        // =========================================================
        Schema::create('kategori_kegiatans', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->text('keterangan')->nullable();
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        // =========================================================
        // 2. MASTER KEGIATAN
        // =========================================================
        Schema::create('kegiatans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_kegiatan_id')
                ->nullable()
                ->constrained('kategori_kegiatans')
                ->nullOnDelete();
            $table->string('nama');
            // jenis kegiatan (mis. ibadah/belajar/kegiatan pondok)
            $table->string('jenis')->nullable();
            $table->string('lokasi')->nullable();
            $table->boolean('wajib')->default(true);
            $table->boolean('aktif')->default(true);
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        // =========================================================
        // 3. GURU / PEMBINA
        // =========================================================
        Schema::create('gurus', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('jabatan')->nullable();
            $table->string('telepon')->nullable();
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        // =========================================================
        // 4. JADWAL KEGIATAN (satu kegiatan boleh banyak jadwal)
        // =========================================================
        Schema::create('jadwal_kegiatans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kegiatan_id')
                ->constrained('kegiatans')
                ->cascadeOnDelete();
            // hari: 0=Minggu .. 6=Sabtu (disimpan sebagai string untuk kemudahan)
            $table->string('hari');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            // guru/pembina utama
            $table->foreignId('guru_id')
                ->nullable()
                ->constrained('gurus')
                ->nullOnDelete();
            // kelas/kelompok peserta -> pakai kamar_santris yang sudah ada
            $table->foreignId('kamar_santri_id')
                ->nullable()
                ->constrained('kamar_santris')
                ->nullOnDelete();
            $table->string('lokasi')->nullable();
            $table->integer('toleransi_menit')->default(0);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        // =========================================================
        // 5. PEMBINA PENDAMPING (many-to-many jadwal <-> guru)
        // =========================================================
        Schema::create('guru_pendamping_jadwal', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jadwal_kegiatan_id')
                ->constrained('jadwal_kegiatans')
                ->cascadeOnDelete();
            $table->foreignId('guru_id')
                ->constrained('gurus')
                ->cascadeOnDelete();
            $table->timestamps();
        });

        // =========================================================
        // 6. PRESENSI KEGIATAN
        // =========================================================
        Schema::create('presensi_kegiatans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jadwal_kegiatan_id')
                ->constrained('jadwal_kegiatans')
                ->cascadeOnDelete();
            $table->foreignId('kegiatan_id')
                ->nullable()
                ->constrained('kegiatans')
                ->nullOnDelete();
            $table->foreignId('santri_id')
                ->constrained('santris')
                ->cascadeOnDelete();
            $table->date('tanggal');
            $table->time('jam_presensi')->nullable();
            $table->enum('status', [
                'hadir', 'terlambat', 'izin', 'sakit', 'tidak_hadir',
            ])->default('hadir');
            $table->enum('metode', [
                'rfid', 'qrcode', 'manual',
            ])->default('manual');
            $table->text('catatan')->nullable();
            $table->timestamps();

            // satu santri satu presensi per jadwal per hari
            $table->unique(['jadwal_kegiatan_id', 'santri_id', 'tanggal'], 'presensi_unik');
        });

        // =========================================================
        // 7. MASTER JENIS PELANGGARAN
        // =========================================================
        Schema::create('jenis_pelanggarans', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('kategori')->nullable();
            $table->string('tingkat')->nullable();
            $table->integer('poin')->default(0);
            $table->text('keterangan')->nullable();
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        // =========================================================
        // 8. PELANGGARAN SANTRI
        // =========================================================
        Schema::create('pelanggarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('santri_id')
                ->constrained('santris')
                ->cascadeOnDelete();
            $table->foreignId('jenis_pelanggaran_id')
                ->constrained('jenis_pelanggarans')
                ->cascadeOnDelete();
            $table->date('tanggal');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        // =========================================================
        // 9. ATURAN KAFARAH / PEMBINAAN (fleksibel, ditentukan admin)
        // =========================================================
        Schema::create('aturan_kafarahs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jenis_pelanggaran_id')
                ->constrained('jenis_pelanggarans')
                ->cascadeOnDelete();
            $table->text('konsekuensi')->nullable();
            $table->string('bentuk_pembinaan')->nullable();
            $table->integer('poin_batas')->nullable();
            $table->date('tanggal_mulai')->nullable();
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        // =========================================================
        // 10. PELAKSANAAN PEMBINAAN / KAFARAH
        // =========================================================
        Schema::create('pembinaans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('santri_id')
                ->constrained('santris')
                ->cascadeOnDelete();
            $table->foreignId('pelanggaran_id')
                ->nullable()
                ->constrained('pelanggarans')
                ->nullOnDelete();
            $table->foreignId('aturan_kafarah_id')
                ->nullable()
                ->constrained('aturan_kafarahs')
                ->nullOnDelete();
            $table->date('tanggal');
            // pembina (guru) yang melaksanakan
            $table->foreignId('pembina_id')
                ->nullable()
                ->constrained('gurus')
                ->nullOnDelete();
            $table->enum('status', [
                'belum_dilaksanakan', 'proses', 'selesai', 'dibatalkan',
            ])->default('belum_dilaksanakan');
            $table->boolean('verifikasi')->default(false);
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembinaans');
        Schema::dropIfExists('aturan_kafarahs');
        Schema::dropIfExists('pelanggarans');
        Schema::dropIfExists('jenis_pelanggarans');
        Schema::dropIfExists('presensi_kegiatans');
        Schema::dropIfExists('guru_pendamping_jadwal');
        Schema::dropIfExists('jadwal_kegiatans');
        Schema::dropIfExists('gurus');
        Schema::dropIfExists('kegiatans');
        Schema::dropIfExists('kategori_kegiatans');
    }
};
