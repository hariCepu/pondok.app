<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ukp_beds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kamar_id')
                ->constrained('ukp_kamars')
                ->cascadeOnDelete();
            $table->string('nama_bed');
            // kosong | terisi | maintenance
            $table->enum('status', ['kosong', 'terisi', 'maintenance'])
                ->default('kosong');
            $table->boolean('aktif')->default(true);
            $table->timestamps();

            $table->index(['kamar_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ukp_beds');
    }
};
