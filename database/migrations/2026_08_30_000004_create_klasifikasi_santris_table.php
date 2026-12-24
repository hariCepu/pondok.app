<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('klasifikasi_santris', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 50)->unique();
            $table->string('nama');
            $table->string('keterangan')->nullable();
            $table->integer('urutan')->default(0);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        // Link klasifikasi pembelajaran ke santri (dipilih setelah daftar & mengikuti pembelajaran).
        Schema::table('santris', function (Blueprint $table) {
            $table->foreignId('klasifikasi_santri_id')
                ->nullable()
                ->after('pelajar_id')
                ->constrained('klasifikasi_santris')
                ->nullOnDelete();
        });

        DB::table('klasifikasi_santris')->insert([
            [
                'kode' => 'kelas_lambatan',
                'nama' => 'Kelas Lambatan',
                'keterangan' => 'Klasifikasi santri dengan kecepatan belajar lambat.',
                'urutan' => 1,
                'aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode' => 'kelas_cepatan',
                'nama' => 'Kelas Cepatan',
                'keterangan' => 'Klasifikasi santri dengan kecepatan belajar cepat.',
                'urutan' => 2,
                'aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode' => 'saringan',
                'nama' => 'Saringan',
                'keterangan' => 'Santri yang sedang dalam tahap seleksi / saringan.',
                'urutan' => 3,
                'aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        Schema::table('santris', function (Blueprint $table) {
            $table->dropConstrainedForeignId('klasifikasi_santri_id');
        });

        Schema::dropIfExists('klasifikasi_santris');
    }
};