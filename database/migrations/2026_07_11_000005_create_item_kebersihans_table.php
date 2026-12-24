<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('item_kebersihans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fasilitas_kebersihan_id')->constrained()->cascadeOnDelete();
            $table->string('nama_item');
            $table->timestamps();
        });

        Schema::table('checklist_kebersihan_items', function (Blueprint $table) {
            $table->dropForeign(['fasilitas_kebersihan_id']);
            $table->dropColumn('fasilitas_kebersihan_id');
            $table->foreignId('item_kebersihan_id')->constrained()->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('checklist_kebersihan_items', function (Blueprint $table) {
            $table->dropForeign(['item_kebersihan_id']);
            $table->dropColumn('item_kebersihan_id');
            $table->foreignId('fasilitas_kebersihan_id')->constrained()->cascadeOnDelete();
        });

        Schema::dropIfExists('item_kebersihans');
    }
};
