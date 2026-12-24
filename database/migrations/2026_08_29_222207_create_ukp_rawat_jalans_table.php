<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ukp_rawat_jalans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pemeriksaan_id')
                ->constrained('ukp_pemeriksaans')
                ->cascadeOnDelete();
            $table->foreignId('pasien_kesehatan_id')
                ->constrained('ukp_pasien_kesehatans')
                ->cascadeOnDelete();
            $table->foreignId('unit_ukp_id')
                ->constrained('ukp_units');

            $table->text('tindakan')->nullable();
            $table->date('jadwal_kontrol')->nullable();
            $table->text('catatan')->nullable();

            $table->enum('status', ['proses', 'selesai'])->default('proses');

            $table->foreignId('petugas_id')
                ->nullable()
                ->constrained('gurus')
                ->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();

            $table->index(['unit_ukp_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ukp_rawat_jalans');
    }
};
