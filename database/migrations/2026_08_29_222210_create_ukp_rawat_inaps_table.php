<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ukp_rawat_inaps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pasien_kesehatan_id')
                ->constrained('ukp_pasien_kesehatans')
                ->cascadeOnDelete();
            $table->foreignId('unit_ukp_id')
                ->constrained('ukp_units');
            $table->foreignId('bed_id')
                ->nullable()
                ->constrained('ukp_beds')
                ->nullOnDelete();

            $table->date('tanggal_masuk');
            $table->time('jam_masuk')->nullable();
            $table->date('tanggal_keluar')->nullable();

            $table->text('diagnosis')->nullable();

            // dirawat | observasi | menunggu_rujukan | pulang | dirujuk
            $table->enum('status', [
                'dirawat', 'observasi', 'menunggu_rujukan', 'pulang', 'dirujuk',
            ])->default('dirawat');

            $table->foreignId('petugas_id')
                ->nullable()
                ->constrained('gurus')
                ->nullOnDelete();
            $table->text('catatan')->nullable();

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();

            $table->index(['unit_ukp_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ukp_rawat_inaps');
    }
};
