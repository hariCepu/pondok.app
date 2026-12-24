<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posisi_gurus', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 50)->unique();
            $table->string('nama');
            $table->string('keterangan')->nullable();
            $table->integer('urutan')->default(0);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('guru_posisi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guru_id')
                ->constrained('gurus')
                ->cascadeOnDelete();
            $table->foreignId('posisi_guru_id')
                ->constrained('posisi_gurus')
                ->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['guru_id', 'posisi_guru_id']);
        });

        DB::table('posisi_gurus')->insert([
            [
                'kode' => 'petugas_kesehatan',
                'nama' => 'Petugas Kesehatan',
                'keterangan' => 'Menjadi petugas pelayanan UKP / kesehatan.',
                'urutan' => 1,
                'aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode' => 'koordinator_kebersihan',
                'nama' => 'Koordinator Kebersihan',
                'keterangan' => 'Koordinator kebersihan lingkungan.',
                'urutan' => 2,
                'aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode' => 'koordinator_tamu_vip',
                'nama' => 'Koordinator Tamu VIP',
                'keterangan' => 'Koordinator penanganan tamu VIP.',
                'urutan' => 3,
                'aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('guru_posisi');
        Schema::dropIfExists('posisi_gurus');
    }
};