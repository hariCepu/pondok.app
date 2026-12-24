<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tamu_rombongans', function (Blueprint $table) {
            $table->string('asal')->nullable()->after('ketua_rombongan');
            $table->integer('jumlah_laki_laki')->default(0)->after('jumlah_tamu');
            $table->integer('jumlah_perempuan')->default(0)->after('jumlah_laki_laki');
        });
    }

    public function down(): void
    {
        Schema::table('tamu_rombongans', function (Blueprint $table) {
            $table->dropColumn(['asal', 'jumlah_laki_laki', 'jumlah_perempuan']);
        });
    }
};
