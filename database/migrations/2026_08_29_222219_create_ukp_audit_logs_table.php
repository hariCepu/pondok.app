<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ukp_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->string('module');          // mis. ukp_pemeriksaan, ukp_rawat_inap, ukp_transfer_obat
            $table->string('action');          // create | update | delete | status
            $table->unsignedBigInteger('record_id')->nullable();
            $table->json('data_sebelum')->nullable();
            $table->json('data_sesudah')->nullable();
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->timestamps();

            $table->index(['module', 'record_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ukp_audit_logs');
    }
};
