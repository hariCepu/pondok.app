<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tipe / sistem boarding santri:
     *  - sekolah : mondok + sekolah
     *  - kuliah  : mondok + kuliah
     *  - reguler : boarding reguler
     *  - person  : bayar mandiri (individu)
     */
    public function up(): void
    {
        Schema::table('santris', function (Blueprint $table) {
            $table->string('tipe_boarding')
                ->nullable()
                ->after('pelajar_id');
        });
    }

    public function down(): void
    {
        Schema::table('santris', function (Blueprint $table) {
            $table->dropColumn('tipe_boarding');
        });
    }
};
