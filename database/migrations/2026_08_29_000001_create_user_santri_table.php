<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * PIVOT: relasi wali (User) <-> Santri (many-to-many).
     *
     * Memungkinkan satu wali terhubung ke satu atau beberapa santri
     * tanpa mengubah struktur tabel `santris` yang sudah ada.
     */
    public function up(): void
    {
        Schema::create('user_santri', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->foreignId('santri_id')
                ->constrained('santris')
                ->cascadeOnDelete();
            // hubungan: ayah / ibu / wali
            $table->string('hubungan')->nullable();
            $table->boolean('is_primary')->default(false);
            $table->timestamps();

            $table->unique(['user_id', 'santri_id'], 'user_santri_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_santri');
    }
};
