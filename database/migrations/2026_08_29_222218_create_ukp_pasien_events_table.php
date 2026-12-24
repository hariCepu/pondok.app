<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ukp_pasien_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_kesehatan_id')
                ->constrained('ukp_event_kesehatans')
                ->cascadeOnDelete();

            // Tipe peserta: santri | guru | tamu | peserta_luar
            $table->enum('pasien_type', ['santri', 'guru', 'tamu', 'peserta_luar'])
                ->default('santri');
            $table->foreignId('santri_id')
                ->nullable()
                ->constrained('santris')
                ->nullOnDelete();
            $table->foreignId('guru_id')
                ->nullable()
                ->constrained('gurus')
                ->nullOnDelete();
            $table->foreignId('tamu_id')
                ->nullable()
                ->constrained('tamus')
                ->nullOnDelete();

            $table->string('nama_peserta_luar')->nullable();
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan'])->nullable();

            $table->dateTime('waktu_kejadian')->nullable();
            $table->string('lokasi')->nullable();
            $table->text('keluhan')->nullable();
            $table->text('pemeriksaan')->nullable();
            $table->text('tindakan')->nullable();
            $table->text('obat')->nullable();

            $table->foreignId('petugas_id')
                ->nullable()
                ->constrained('gurus')
                ->nullOnDelete();

            // selesai_lokasi | dibawa_ukp | dirujuk_rs
            $table->enum('status_akhir', [
                'selesai_lokasi', 'dibawa_ukp', 'dirujuk_rs',
            ])->default('selesai_lokasi');
            $table->text('catatan')->nullable();

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();

            $table->index(['event_kesehatan_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ukp_pasien_events');
    }
};
