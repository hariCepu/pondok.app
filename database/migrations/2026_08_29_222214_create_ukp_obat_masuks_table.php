<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ukp_obat_masuks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('obat_id')
                ->constrained('ukp_obats')
                ->cascadeOnDelete();
            $table->foreignId('unit_ukp_id')
                ->constrained('ukp_units');
            $table->decimal('jumlah', 12, 2);
            $table->date('tanggal');
            $table->string('sumber')->nullable(); // supplier / donor
            $table->string('no_faktur')->nullable();
            $table->text('keterangan')->nullable();

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();

            $table->index(['unit_ukp_id', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ukp_obat_masuks');
    }
};
