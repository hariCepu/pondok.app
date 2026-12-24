<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tamus', function (Blueprint $table) {

            $table->id();

            // Data Utama
            $table->string('nama_tamu');
            $table->string('nomor_hp')->nullable();
            $table->string('asal')->nullable();
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan'])->nullable();
            $table->date('tanggal_kunjungan')->nullable();
            $table->time('jam_masuk')->nullable();
            $table->text('keperluan')->nullable();
            $table->string('bertemu_dengan')->nullable();

            // Status Menginap
            $table->boolean('status_menginap')->default(false);

            // Identitas
            $table->enum('jenis_identitas', ['KTP', 'SIM', 'Paspor', 'Lainnya'])->nullable();
            $table->string('nomor_identitas')->nullable();

            // Jika Menginap
            $table->string('kamar_tamu')->nullable();
            $table->date('tanggal_checkin')->nullable();
            $table->date('tanggal_checkout')->nullable();
            $table->integer('lama_menginap')->nullable();
            $table->string('kartu_akses')->nullable();
            $table->string('nomor_rfid')->nullable()->unique();
            $table->string('qrcode')->nullable()->unique();

            // Status Kunjungan
            $table->enum('status_kunjungan', ['Menunggu', 'Masuk', 'Menginap', 'Keluar', 'Selesai'])
                ->default('Menunggu');

            // Catatan
            $table->text('catatan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tamus');
    }
};
