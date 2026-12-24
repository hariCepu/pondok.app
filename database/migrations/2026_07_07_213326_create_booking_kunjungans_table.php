<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booking_kunjungans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_rombongan');
            $table->string('ketua_rombongan');
            $table->string('nomor_hp_ketua')->nullable();
            $table->string('asal')->nullable();
            $table->integer('jumlah_laki_dewasa')->default(0);
            $table->integer('jumlah_wanita_dewasa')->default(0);
            $table->integer('jumlah_anak_anak')->default(0);
            $table->integer('total_tamu')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_kunjungans');
    }
};
