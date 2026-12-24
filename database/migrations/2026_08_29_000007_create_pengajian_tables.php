<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Pantauan hasil belajar / pengajian santri.
     *  - bidang_pengajians : master bidang (mis. Tahfidz, Kitab Kuning, dsb).
     *  - progress_pengajians : capaian/posisi terbaru santri di tiap bidang.
     */
    public function up(): void
    {
        Schema::create('bidang_pengajians', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->text('keterangan')->nullable();
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('progress_pengajians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('santri_id')
                ->constrained('santris')
                ->cascadeOnDelete();
            $table->foreignId('bidang_pengajian_id')
                ->constrained('bidang_pengajians')
                ->cascadeOnDelete();
            // posisi/capaian terbaru, mis. "Juz 15" / "Kitab Al-Jurumiyah Bab 3"
            $table->string('posisi')->nullable();
            // deskripsi tambahan capaian
            $table->text('keterangan')->nullable();
            // progres 0-100 (opsional, untuk tampilan bar)
            $table->integer('persentase')->nullable()->default(0);
            $table->date('tanggal_update');
            $table->timestamps();

            // satu baris capaian terbaru per santri per bidang
            $table->unique(['santri_id', 'bidang_pengajian_id'], 'progress_pengajian_unik');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('progress_pengajians');
        Schema::dropIfExists('bidang_pengajians');
    }
};
