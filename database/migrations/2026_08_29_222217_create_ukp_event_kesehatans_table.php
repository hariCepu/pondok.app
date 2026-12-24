<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ukp_event_kesehatans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kegiatan_id')
                ->nullable()
                ->constrained('kegiatans')
                ->nullOnDelete();

            $table->string('nama_event');
            $table->date('tanggal_event');
            $table->string('lokasi_event')->nullable();

            $table->foreignId('penanggung_jawab_id')
                ->nullable()
                ->constrained('gurus')
                ->nullOnDelete();
            $table->json('petugas_kesehatan')->nullable(); // list guru_id

            $table->text('catatan')->nullable();
            $table->boolean('aktif')->default(true);

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();

            $table->index(['tanggal_event']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ukp_event_kesehatans');
    }
};
