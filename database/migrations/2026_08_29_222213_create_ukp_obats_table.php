<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ukp_obats', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();
            $table->string('nama');
            $table->foreignId('unit_ukp_id')
                ->constrained('ukp_units');

            $table->string('kategori')->nullable();
            $table->string('satuan')->nullable();

            // Nilai stok ringkas (dikelola via ukp_stock_movement)
            $table->decimal('stok', 12, 2)->default(0);
            $table->decimal('stok_minimum', 12, 2)->default(0);

            $table->string('batch')->nullable();
            $table->date('tanggal_kadaluarsa')->nullable();

            $table->boolean('aktif')->default(true);
            $table->text('keterangan')->nullable();

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();

            $table->index(['unit_ukp_id', 'kategori']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ukp_obats');
    }
};
