<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tamu_rombongans', function (Blueprint $table) {
            $table->foreignId('booking_kunjungan_id')
                ->nullable()
                ->constrained('booking_kunjungans')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('tamu_rombongans', function (Blueprint $table) {
            $table->dropForeign(['booking_kunjungan_id']);
            $table->dropColumn('booking_kunjungan_id');
        });
    }
};
