<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('santris', function (Blueprint $table) {

            $table->id();

            // PONDOK
            $table->string('pondok');

            // IDENTITAS
            $table->string('nis')->unique();
            $table->string('nama');

            // RELASI
            $table->foreignId('status_id')
                ->nullable()
                ->constrained('statuses')
                ->nullOnDelete();

            $table->foreignId('pelajar_id')
                ->nullable()
                ->constrained('pelajars')
                ->nullOnDelete();

            // DATA PRIBADI
            $table->date('tanggal_lahir');
            $table->integer('umur')->nullable();

            $table->string('asal');
            $table->string('wali');
            $table->string('nomor_hp')->nullable();

            // FOTO
            $table->string('foto')->nullable();

            // RFID SYSTEM
            $table->string('rfid')->nullable()->index();
            $table->boolean('rfid_aktif')->default(true);

            // QR SYSTEM
            $table->string('qrcode')->nullable()->index();
            $table->boolean('qrcode_aktif')->default(true);

            // STATUS AKTIF SANTRI
            $table->boolean('aktif')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('santris');
    }
};