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
        Schema::table('bjs_perbengkelans', function (Blueprint $table) {
            $table->string('foto_kegiatan', 255)->nullable()->after('bukti_foto');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bjs_perbengkelans', function (Blueprint $table) {
            $table->dropColumn('foto_kegiatan');
        });
    }
};
