<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tamu_rombongans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_rombongan');
            $table->string('ketua_rombongan');
            $table->string('nomor_hp_ketua')->nullable();
            $table->integer('jumlah_tamu')->default(1);
            $table->integer('jumlah_bus')->default(0);
            $table->integer('jumlah_mobil')->default(0);
            $table->text('nomor_polisi')->nullable();
            $table->json('kode_qrcodes')->nullable();
            $table->enum('status_kunjungan', ['Menunggu', 'Masuk', 'Selesai'])->default('Menunggu');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tamu_rombongans');
    }
};
