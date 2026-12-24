<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ukp_monitoring_inaps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rawat_inap_id')
                ->constrained('ukp_rawat_inaps')
                ->cascadeOnDelete();

            $table->date('tanggal');
            $table->time('jam')->nullable();

            $table->foreignId('petugas_id')
                ->nullable()
                ->constrained('gurus')
                ->nullOnDelete();

            // Tanda vital
            $table->decimal('suhu', 4, 1)->nullable();
            $table->string('tekanan_darah')->nullable();
            $table->integer('denyut_nadi')->nullable();
            $table->integer('saturasi_oksigen')->nullable();

            $table->text('kondisi')->nullable();
            $table->text('tindakan')->nullable();
            $table->text('obat')->nullable();
            $table->text('catatan')->nullable();

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();

            $table->index(['rawat_inap_id', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ukp_monitoring_inaps');
    }
};
