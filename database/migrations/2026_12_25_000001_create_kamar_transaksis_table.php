<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kamar_transaksis', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kamar_id')
                ->nullable()
                ->constrained('kamars')
                ->nullOnDelete();
            $table->string('nama_kamar');

            $table->string('jenis_tamu', 20)->nullable();
            $table->foreignId('tamu_id')
                ->nullable()
                ->constrained('tamus')
                ->nullOnDelete();
            $table->foreignId('tamu_rombongan_id')
                ->nullable()
                ->constrained('tamu_rombongans')
                ->nullOnDelete();
            $table->string('nama_tamu');

            $table->foreignId('kategori_tamu_id')
                ->nullable()
                ->constrained('kategori_tamus')
                ->nullOnDelete();
            $table->foreignId('tipe_kamar_id')
                ->nullable()
                ->constrained('tipe_kamars')
                ->nullOnDelete();

            $table->date('tanggal_checkin');
            $table->date('tanggal_rencana_checkout')->nullable();
            $table->date('tanggal_checkout')->nullable();
            $table->integer('lama_menginap')->nullable();
            $table->unsignedInteger('jumlah_penghuni')->default(1);
            $table->text('keterangan')->nullable();

            $table->string('status', 20)->default('aktif');

            $table->foreignId('petugas_checkin_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->foreignId('petugas_checkout_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('checked_in_at')->nullable();
            $table->timestamp('checked_out_at')->nullable();

            $table->timestamps();

            $table->index(['kamar_id', 'status']);
            $table->index('tanggal_checkin');
            $table->index('tanggal_checkout');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kamar_transaksis');
    }
};
