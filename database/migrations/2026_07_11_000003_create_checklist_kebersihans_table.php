<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('checklist_kebersihans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kelompok_kebersihan_id')->constrained()->cascadeOnDelete();
            $table->date('tanggal');
            $table->string('koordinator');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('checklist_kebersihans');
    }
};
