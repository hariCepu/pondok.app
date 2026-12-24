<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('devices', function (Blueprint $table) {
            $table->string('server_url')->nullable()->after('ip_address');
            $table->string('mac_address')->nullable()->after('server_url');
            $table->text('description')->nullable()->after('mac_address');
        });
    }

    public function down(): void
    {
        Schema::table('devices', function (Blueprint $table) {
            $table->dropColumn(['server_url', 'mac_address', 'description']);
        });
    }
};
