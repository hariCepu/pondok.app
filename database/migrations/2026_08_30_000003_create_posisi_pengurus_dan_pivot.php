<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posisi_pengurus', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 50)->unique();
            $table->string('nama');
            $table->string('keterangan')->nullable();
            $table->integer('urutan')->default(0);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('pengurus_posisi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guru_id')
                ->constrained('gurus')
                ->cascadeOnDelete();
            $table->foreignId('posisi_pengurus_id')
                ->constrained('posisi_pengurus')
                ->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['guru_id', 'posisi_pengurus_id']);
        });

        DB::table('posisi_pengurus')->insert([
            [
                'kode' => 'pengurus_harian',
                'nama' => 'Pengurus Harian',
                'keterangan' => 'Pengurus harian pondok.',
                'urutan' => 1,
                'aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode' => 'pengurus_sekretaris',
                'nama' => 'Pengurus Sekretaris',
                'keterangan' => 'Pengurus yang menangani kesekretariatan.',
                'urutan' => 2,
                'aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode' => 'pengurus_bendahara',
                'nama' => 'Pengurus Bendahara',
                'keterangan' => 'Pengurus yang menangani keuangan.',
                'urutan' => 3,
                'aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('pengurus_posisi');
        Schema::dropIfExists('posisi_pengurus');
    }
};