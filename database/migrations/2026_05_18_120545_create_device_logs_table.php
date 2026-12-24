<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('device_logs', function (Blueprint $table) {

            $table->id();

            $table->foreignId('santri_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->enum('type', ['rfid','qrcode']);

            $table->string('value')->nullable();

            $table->enum('action', [
                'assign',
                'replace',
                'remove',
                'generate',
                'deactivate'
            ]);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('device_logs');
    }
};
