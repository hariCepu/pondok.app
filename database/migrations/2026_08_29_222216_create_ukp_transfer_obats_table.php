<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ukp_transfer_obats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('obat_id')
                ->constrained('ukp_obats')
                ->cascadeOnDelete();
            $table->foreignId('dari_unit_id')
                ->constrained('ukp_units');
            $table->foreignId('ke_unit_id')
                ->constrained('ukp_units');
            $table->decimal('jumlah', 12, 2);
            $table->date('tanggal');
            $table->enum('status', ['draft', 'selesai'])->default('draft');
            $table->string('keterangan')->nullable();

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ukp_transfer_obats');
    }
};
