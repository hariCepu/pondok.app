<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('santris', function (Blueprint $table) {

            if (!Schema::hasColumn('santris', 'nomor_hp')) {
                $table->string('nomor_hp')
                    ->nullable()
                    ->after('wali');
            }

            if (!Schema::hasColumn('santris', 'rfid')) {
                $table->string('rfid')
                    ->nullable()
                    ->after('nomor_hp');
            }

            if (!Schema::hasColumn('santris', 'rfid_status')) {
                $table->enum('rfid_status', ['aktif', 'nonaktif'])
                    ->default('aktif')
                    ->after('rfid');
            }

            if (!Schema::hasColumn('santris', 'qrcode')) {
                $table->string('qrcode')
                    ->nullable()
                    ->after('rfid_status');
            }

            if (!Schema::hasColumn('santris', 'qrcode_status')) {
                $table->enum('qrcode_status', ['aktif', 'nonaktif'])
                    ->default('aktif')
                    ->after('qrcode');
            }

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('santris', function (Blueprint $table) {

            $columns = [];

            if (Schema::hasColumn('santris', 'nomor_hp')) {
                $columns[] = 'nomor_hp';
            }

            if (Schema::hasColumn('santris', 'rfid')) {
                $columns[] = 'rfid';
            }

            if (Schema::hasColumn('santris', 'rfid_status')) {
                $columns[] = 'rfid_status';
            }

            if (Schema::hasColumn('santris', 'qrcode')) {
                $columns[] = 'qrcode';
            }

            if (Schema::hasColumn('santris', 'qrcode_status')) {
                $columns[] = 'qrcode_status';
            }

            if (!empty($columns)) {
                $table->dropColumn($columns);
            }

        });
    }
};