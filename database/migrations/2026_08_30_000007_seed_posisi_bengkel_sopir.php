<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('posisi_gurus')->insertOrIgnore([
            [
                'kode' => 'koordinator_bengkel',
                'nama' => 'Koordinator Bengkel',
                'keterangan' => 'Koordinator bidang perbengkelan.',
                'urutan' => 20,
                'aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode' => 'koordinator_sopir',
                'nama' => 'Koordinator Sopir',
                'keterangan' => 'Koordinator bidang supir / transportasi.',
                'urutan' => 21,
                'aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode' => 'sopir',
                'nama' => 'Sopir',
                'keterangan' => 'Supir kendaraan pondok.',
                'urutan' => 22,
                'aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode' => 'mekanik',
                'nama' => 'Mekanik',
                'keterangan' => 'Pegawai / teknisi bengkel.',
                'urutan' => 23,
                'aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        DB::table('posisi_gurus')
            ->whereIn('kode', ['koordinator_bengkel', 'koordinator_sopir', 'sopir', 'mekanik'])
            ->delete();
    }
};