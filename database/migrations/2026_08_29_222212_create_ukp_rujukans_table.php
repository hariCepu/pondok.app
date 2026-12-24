<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ukp_rujukans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pasien_kesehatan_id')
                ->constrained('ukp_pasien_kesehatans')
                ->cascadeOnDelete();
            $table->foreignId('unit_ukp_id')
                ->constrained('ukp_units');

            $table->date('tanggal');
            $table->time('jam')->nullable();

            $table->string('nama_rumah_sakit');
            $table->text('alasan')->nullable();
            $table->text('diagnosis')->nullable();

            $table->foreignId('petugas_id')
                ->nullable()
                ->constrained('gurus')
                ->nullOnDelete();
            $table->foreignId('pendamping_id')
                ->nullable()
                ->constrained('gurus')
                ->nullOnDelete();
            $table->string('kendaraan')->nullable();
            $table->text('catatan')->nullable();

            // persiapan | dirujuk | ditangani_rs | selesai | kembali
            $table->enum('status', [
                'persiapan', 'dirujuk', 'ditangani_rs', 'selesai', 'kembali',
            ])->default('persiapan');

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();

            $table->index(['unit_ukp_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ukp_rujukans');
    }
};
