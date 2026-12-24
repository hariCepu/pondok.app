<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rfid_logs', function (Blueprint $table) {
            $table->foreignId('santri_id')->nullable()->constrained()->nullOnDelete()->after('uid');
            $table->string('status')->default('success')->after('santri_id');
            $table->text('description')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('rfid_logs', function (Blueprint $table) {
            $table->dropForeign(['santri_id']);
            $table->dropColumn(['santri_id', 'status', 'description']);
        });
    }
};
