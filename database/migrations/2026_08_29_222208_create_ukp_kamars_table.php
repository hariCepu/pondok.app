<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ukp_kamars', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_ukp_id')
                ->constrained('ukp_units');
            $table->string('nama_kamar');
            $table->string('nama_bangunan')->nullable();
            $table->text('keterangan')->nullable();
            $table->boolean('aktif')->default(true);
            $table->timestamps();

            $table->index(['unit_ukp_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ukp_kamars');
    }
};
