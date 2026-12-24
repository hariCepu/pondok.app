<?php

namespace Database\Seeders;

use App\Models\UkpKamar;
use App\Models\UkpObat;
use App\Models\UkpUnit;
use Illuminate\Database\Seeder;

class UkpSeeder extends Seeder
{
    public function run(): void
    {
        $putra = UkpUnit::firstOrCreate(
            ['kode' => 'PUTRA'],
            ['nama' => 'UKP Putra', 'keterangan' => 'Unit Kesehatan Putra', 'aktif' => true],
        );
        $putri = UkpUnit::firstOrCreate(
            ['kode' => 'PUTRI'],
            ['nama' => 'UKP Putri', 'keterangan' => 'Unit Kesehatan Putri', 'aktif' => true],
        );
        UkpUnit::firstOrCreate(
            ['kode' => 'EVENT'],
            ['nama' => 'Gudang Event', 'keterangan' => 'Stok/P3K kegiatan & event', 'aktif' => true],
        );

        // Contoh kamar & bed UKP
        $kamarPutra = UkpKamar::firstOrCreate(
            ['unit_ukp_id' => $putra->id, 'nama_kamar' => 'Ruang Putra 1'],
            ['nama_bangunan' => 'Wisma Putra'],
        );
        $kamarPutra->beds()->firstOrCreate(['nama_bed' => 'Bed 1']);
        $kamarPutra->beds()->firstOrCreate(['nama_bed' => 'Bed 2']);

        $kamarPutri = UkpKamar::firstOrCreate(
            ['unit_ukp_id' => $putri->id, 'nama_kamar' => 'Ruang Putri 1'],
            ['nama_bangunan' => 'Wisma Putri'],
        );
        $kamarPutri->beds()->firstOrCreate(['nama_bed' => 'Bed 1']);

        // Contoh obat
        $obatPutra = [
            ['kode' => 'OBT-PRA-01', 'nama' => 'Paracetamol 500mg', 'kategori' => 'Analgesik', 'satuan' => 'butir', 'stok' => 200, 'stok_minimum' => 50],
            ['kode' => 'OBT-PRA-02', 'nama' => 'Oralit', 'kategori' => 'Elektrolit', 'satuan' => 'sachet', 'stok' => 100, 'stok_minimum' => 30],
        ];
        foreach ($obatPutra as $o) {
            UkpObat::firstOrCreate(
                ['kode' => $o['kode']],
                array_merge($o, ['unit_ukp_id' => $putra->id, 'aktif' => true]),
            );
        }

        $obatPutri = [
            ['kode' => 'OBT-PRI-01', 'nama' => 'Paracetamol 500mg', 'kategori' => 'Analgesik', 'satuan' => 'butir', 'stok' => 150, 'stok_minimum' => 40],
            ['kode' => 'OBT-PRI-02', 'nama' => 'Antasida', 'kategori' => 'Antasida', 'satuan' => 'strip', 'stok' => 60, 'stok_minimum' => 20],
        ];
        foreach ($obatPutri as $o) {
            UkpObat::firstOrCreate(
                ['kode' => $o['kode']],
                array_merge($o, ['unit_ukp_id' => $putri->id, 'aktif' => true]),
            );
        }
    }
}
