<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ukp_stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('obat_id')
                ->constrained('ukp_obats')
                ->cascadeOnDelete();
            $table->foreignId('unit_ukp_id')
                ->constrained('ukp_units');

            $table->date('tanggal');
            $table->time('jam')->nullable();

            // masuk | keluar | pemberian_pasien | transfer_masuk | transfer_keluar | rusak | kadaluarsa | penyesuaian
            $table->string('jenis');

            $table->decimal('jumlah_masuk', 12, 2)->default(0);
            $table->decimal('jumlah_keluar', 12, 2)->default(0);
            $table->decimal('stok_sebelum', 12, 2)->default(0);
            $table->decimal('stok_sesudah', 12, 2)->default(0);

            $table->string('sumber')->nullable(); // supplier / unit asal
            $table->string('tujuan')->nullable(); // unit tujuan / pasien

            $table->foreignId('pasien_kesehatan_id')
                ->nullable()
                ->constrained('ukp_pasien_kesehatans')
                ->nullOnDelete();
            $table->foreignId('petugas_id')
                ->nullable()
                ->constrained('gurus')
                ->nullOnDelete();
            $table->string('referensi')->nullable(); // mis. id pemeriksaan/rawat_jalan
            $table->text('keterangan')->nullable();

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();

            $table->index(['obat_id', 'tanggal']);
            $table->index(['unit_ukp_id', 'jenis']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ukp_stock_movements');
    }
};
