<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('checklist_kebersihans', function (Blueprint $table) {
            $table->enum('periode', ['harian', 'mingguan', 'bulanan'])
                ->default('harian')
                ->after('tanggal');
            $table->string('foto')->nullable()->after('koordinator');
        });
    }

    public function down(): void
    {
        Schema::table('checklist_kebersihans', function (Blueprint $table) {
            $table->dropColumn(['periode', 'foto']);
        });
    }
};