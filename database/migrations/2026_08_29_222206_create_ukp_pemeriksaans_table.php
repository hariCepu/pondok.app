<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ukp_pemeriksaans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pasien_kesehatan_id')
                ->constrained('ukp_pasien_kesehatans')
                ->cascadeOnDelete();
            $table->foreignId('unit_ukp_id')
                ->constrained('ukp_units');

            $table->date('tanggal');
            $table->time('jam')->nullable();

            $table->foreignId('petugas_id')
                ->nullable()
                ->constrained('gurus')
                ->nullOnDelete();

            $table->text('keluhan')->nullable();

            // Tanda vital
            $table->decimal('suhu', 4, 1)->nullable();
            $table->string('tekanan_darah')->nullable();
            $table->integer('denyut_nadi')->nullable();
            $table->integer('saturasi_oksigen')->nullable();
            $table->decimal('berat_badan', 5, 1)->nullable();
            $table->decimal('tinggi_badan', 5, 1)->nullable();

            $table->text('diagnosis')->nullable();
            $table->text('tindakan')->nullable();
            $table->text('catatan')->nullable();

            // rawat_jalan | rawat_inap | rujuk | selesai
            $table->enum('keputusan', ['rawat_jalan', 'rawat_inap', 'rujuk', 'selesai'])
                ->nullable();

            $table->string('status')->default('selesai'); // proses | selesai
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();

            $table->index(['unit_ukp_id', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ukp_pemeriksaans');
    }
};
