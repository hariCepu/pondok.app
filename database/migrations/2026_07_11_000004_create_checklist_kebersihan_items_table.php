<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('checklist_kebersihan_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('checklist_kebersihan_id')->constrained()->cascadeOnDelete();
            $table->foreignId('fasilitas_kebersihan_id')->constrained()->cascadeOnDelete();
            $table->boolean('is_checked')->default(false);
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('checklist_kebersihan_items');
    }
};
