<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ukp_jenis_pasiens', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 50)->unique();
            $table->string('nama');
            $table->string('keterangan')->nullable();
            $table->integer('urutan')->default(0);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        // Kenali kolom pasien_type sebagai string agar bisa menyimpan
        // jenis pasien yang ditambahkan lewat pengelolaan.
        Schema::table('ukp_pasien_kesehatans', function (Blueprint $table) {
            $table->string('pasien_type', 50)->default('santri')->change();
        });

        Schema::table('ukp_pasien_events', function (Blueprint $table) {
            $table->string('pasien_type', 50)->default('santri')->change();
        });

        DB::table('ukp_jenis_pasiens')->insert([
            [
                'kode' => 'santri',
                'nama' => 'Santri',
                'keterangan' => 'Pasien dari data santri.',
                'urutan' => 1,
                'aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode' => 'guru',
                'nama' => 'Pengurus / Pegawai / Guru',
                'keterangan' => 'Pasien dari data pengurus / pegawai / guru.',
                'urutan' => 2,
                'aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode' => 'tamu',
                'nama' => 'Tamu',
                'keterangan' => 'Pasien dari data tamu.',
                'urutan' => 3,
                'aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode' => 'peserta_luar',
                'nama' => 'Peserta Luar',
                'keterangan' => 'Peserta/acara dari luar (umumnya untuk pasien event).',
                'urutan' => 4,
                'aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        Schema::table('ukp_pasien_events', function (Blueprint $table) {
            $table->enum('pasien_type', ['santri', 'guru', 'tamu', 'peserta_luar'])->default('santri')->change();
        });

        Schema::table('ukp_pasien_kesehatans', function (Blueprint $table) {
            $table->enum('pasien_type', ['santri', 'guru', 'tamu'])->default('santri')->change();
        });

        Schema::dropIfExists('ukp_jenis_pasiens');
    }
};