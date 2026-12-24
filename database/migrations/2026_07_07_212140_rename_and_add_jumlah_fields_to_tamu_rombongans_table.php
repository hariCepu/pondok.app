<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tamu_rombongans', function (Blueprint $table) {
            $table->renameColumn('jumlah_laki_laki', 'jumlah_laki_dewasa');
            $table->renameColumn('jumlah_perempuan', 'jumlah_wanita_dewasa');
            $table->integer('jumlah_anak_anak')->default(0)->after('jumlah_wanita_dewasa');
        });
    }

    public function down(): void
    {
        Schema::table('tamu_rombongans', function (Blueprint $table) {
            $table->dropColumn('jumlah_anak_anak');
            $table->renameColumn('jumlah_laki_dewasa', 'jumlah_laki_laki');
            $table->renameColumn('jumlah_wanita_dewasa', 'jumlah_perempuan');
        });
    }
};
