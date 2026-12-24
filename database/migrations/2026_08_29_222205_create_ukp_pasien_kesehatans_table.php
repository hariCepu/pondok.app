<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ukp_pasien_kesehatans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_ukp_id')
                ->constrained('ukp_units');

            // Tipe sumber pasien: santri | guru | tamu
            $table->enum('pasien_type', ['santri', 'guru', 'tamu'])
                ->default('santri');

            $table->foreignId('santri_id')
                ->nullable()
                ->constrained('santris')
                ->nullOnDelete();
            $table->foreignId('guru_id')
                ->nullable()
                ->constrained('gurus')
                ->nullOnDelete();
            $table->foreignId('tamu_id')
                ->nullable()
                ->constrained('tamus')
                ->nullOnDelete();

            // Snapshot untuk tampilan cepat (bukan master duplikat)
            $table->string('nama_lengkap')->nullable();
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan'])->nullable();

            $table->string('status')->default('aktif'); // aktif | nonaktif
            $table->text('catatan')->nullable();

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();

            $table->index(['unit_ukp_id', 'pasien_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ukp_pasien_kesehatans');
    }
};
