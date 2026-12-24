<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('tamus', 'foto')) {
            Schema::table('tamus', function (Blueprint $table) {
                $table->string('foto')->nullable()->after('catatan');
            });
        }

        if (! Schema::hasColumn('tamu_rombongans', 'foto')) {
            Schema::table('tamu_rombongans', function (Blueprint $table) {
                $table->string('foto')->nullable()->after('catatan');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('tamus', 'foto')) {
            Schema::table('tamus', function (Blueprint $table) {
                $table->dropColumn('foto');
            });
        }

        if (Schema::hasColumn('tamu_rombongans', 'foto')) {
            Schema::table('tamu_rombongans', function (Blueprint $table) {
                $table->dropColumn('foto');
            });
        }
    }
};
