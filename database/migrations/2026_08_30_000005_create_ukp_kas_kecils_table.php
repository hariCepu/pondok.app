<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ukp_kas_kecils', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal')->useCurrent();
            $table->string('keterangan', 255)->nullable();
            $table->foreignId('unit_ukp_id')->nullable()->constrained('ukp_units')->nullOnDelete();
            $table->decimal('debit', 15, 2)->default(0);
            $table->decimal('kredit', 15, 2)->default(0);
            $table->string('bukti_kwitansi', 255)->nullable();
            $table->text('catatan')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ukp_kas_kecils');
    }
};