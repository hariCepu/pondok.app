<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('antrian_makans', function (Blueprint $table) {
            $table->dropColumn(['nomor_antrian', 'status', 'scan_type']);
        });
    }

    public function down(): void
    {
        Schema::table('antrian_makans', function (Blueprint $table) {
            $table->integer('nomor_antrian')->after('nama');
            $table->enum('status', ['menunggu', 'ambil', 'selesai', 'tidak_hadir'])->default('menunggu')->after('nomor_rfid');
            $table->enum('scan_type', ['manual', 'qrcode', 'rfid'])->default('manual')->after('status');
        });
    }
};
