<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * NOTIFIKASI INTERNAL untuk wali.
     * Siap dihubungkan kemudian ke WhatsApp / layanan lain.
     */
    public function up(): void
    {
        Schema::create('notifikasi_walis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->foreignId('santri_id')
                ->nullable()
                ->constrained('santris')
                ->nullOnDelete();
            $table->string('tipe'); // informasi|kehadiran|izin|pelanggaran|pembinaan|pengumuman
            $table->string('judul');
            $table->text('pesan')->nullable();
            $table->json('data')->nullable();
            $table->boolean('dibaca')->default(false);
            $table->timestamp('dibaca_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'dibaca']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifikasi_walis');
    }
};
