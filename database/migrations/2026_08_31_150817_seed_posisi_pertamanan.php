<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('posisi_gurus')->insertOrIgnore([
            [
                'kode' => 'koordinator_pertamanan',
                'nama' => 'Koordinator Pertamanan & Green House',
                'keterangan' => 'Koordinator bidang pertamanan, perkebunan, peternakan & perikanan.',
                'urutan' => 30,
                'aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode' => 'pertamanan',
                'nama' => 'Petugas Pertamanan',
                'keterangan' => 'Petugas / tukang kebun green house dan lahan.',
                'urutan' => 31,
                'aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        DB::table('posisi_gurus')->whereIn('kode', ['koordinator_pertamanan', 'pertamanan'])->delete();
    }
};
