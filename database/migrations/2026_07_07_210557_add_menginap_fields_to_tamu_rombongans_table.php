<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tamu_rombongans', function (Blueprint $table) {
            $table->boolean('status_menginap')->default(false)->after('jumlah_tamu');
            $table->foreignId('kamar_id')->nullable()->constrained('kamars')->nullOnDelete()->after('status_menginap');
            $table->date('tanggal_checkin')->nullable()->after('kamar_id');
            $table->date('tanggal_checkout')->nullable()->after('tanggal_checkin');
            $table->integer('lama_menginap')->nullable()->after('tanggal_checkout');
            $table->string('kartu_akses')->nullable()->after('lama_menginap');
            $table->string('nomor_rfid')->nullable()->unique()->after('kartu_akses');
        });
    }

    public function down(): void
    {
        Schema::table('tamu_rombongans', function (Blueprint $table) {
            $table->dropColumn([
                'status_menginap',
                'kamar_id',
                'tanggal_checkin',
                'tanggal_checkout',
                'lama_menginap',
                'kartu_akses',
                'nomor_rfid',
            ]);
        });
    }
};
