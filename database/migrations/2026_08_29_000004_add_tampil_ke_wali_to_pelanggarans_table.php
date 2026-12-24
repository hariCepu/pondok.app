<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambah pengaturan "ditampilkan kepada wali" pada pelanggaran.
     * Default TIDAK ditampilkan -> hanya internal sampai disetujui pembina.
     */
    public function up(): void
    {
        Schema::table('pelanggarans', function (Blueprint $table) {
            $table->boolean('tampil_ke_wali')
                ->default(false)
                ->after('keterangan');
        });
    }

    public function down(): void
    {
        Schema::table('pelanggarans', function (Blueprint $table) {
            $table->dropColumn('tampil_ke_wali');
        });
    }
};
