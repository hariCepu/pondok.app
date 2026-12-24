<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('antrian_makans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jadwal_makan_id')->constrained('jadwal_makans')->cascadeOnDelete();
            $table->enum('kategori', ['santri', 'pengurus', 'tamu_umum', 'tamu_vvip']);
            $table->foreignId('santri_id')->nullable()->constrained('santris')->nullOnDelete();
            $table->foreignId('tamu_id')->nullable()->constrained('tamus')->nullOnDelete();
            $table->string('nama')->nullable();
            $table->integer('nomor_antrian');
            $table->string('qrcode')->nullable();
            $table->string('nomor_rfid')->nullable();
            $table->enum('status', ['menunggu', 'ambil', 'selesai', 'tidak_hadir'])->default('menunggu');
            $table->enum('scan_type', ['manual', 'qrcode', 'rfid'])->default('manual');
            $table->timestamp('scanned_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('antrian_makans');
    }
};
