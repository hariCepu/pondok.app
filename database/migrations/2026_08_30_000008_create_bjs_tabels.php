<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bjs_kendaraans', function (Blueprint $table) {
            $table->id();
            $table->string('no_plat', 25);
            $table->string('merk', 100);
            $table->string('jenis_kendaraan', 30)->default('mobil');
            $table->integer('tahun')->nullable();
            $table->string('warna', 30)->nullable();
            $table->decimal('km_terakhir', 10, 1)->nullable();
            $table->boolean('aktif')->default(true);
            $table->string('keterangan')->nullable();
            $table->timestamps();
            $table->index(['no_plat']);
        });

        Schema::create('bjs_jenis_perbaikans', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 50)->unique();
            $table->string('nama', 100);
            $table->string('keterangan')->nullable();
            $table->integer('urutan')->default(0);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('bjs_perbengkelans', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal')->useCurrent();
            $table->foreignId('kendaraan_id')->constrained('bjs_kendaraans');
            $table->foreignId('jenis_perbaikan_id')->constrained('bjs_jenis_perbaikans');
            $table->string('kategori_bengkel', 20)->default('internal'); // internal | eksternal
            $table->string('nama_bengkel', 100)->nullable();
            $table->text('uraian');
            $table->decimal('biaya', 15, 2)->default(0);
            $table->string('status', 20)->default('antrian'); // antrian | proses | selesai
            $table->foreignId('penanggung_jawab_id')->nullable()->constrained('gurus')->nullOnDelete();
            $table->string('bukti_foto', 255)->nullable();
            $table->text('catatan')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['tanggal']);
            $table->index(['kendaraan_id']);
            $table->index(['status']);
        });

        Schema::create('bjs_kegiatan_sopirs', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal')->useCurrent();
            $table->foreignId('kendaraan_id')->constrained('bjs_kendaraans');
            $table->string('jenis_kegiatan', 30)->default('antar_jemput');
            $table->string('tujuan', 255);
            $table->string('penumpang', 255)->nullable();
            $table->foreignId('sopir_id')->nullable()->constrained('gurus')->nullOnDelete();
            $table->time('jam_berangkat')->nullable();
            $table->time('jam_pulang')->nullable();
            $table->decimal('jarak_tempuh', 8, 1)->nullable();
            $table->text('keterangan')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['tanggal']);
            $table->index(['kendaraan_id']);
        });

        Schema::create('bjs_pemakaian_kendaraans', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal')->useCurrent();
            $table->foreignId('kendaraan_id')->constrained('bjs_kendaraans');
            $table->foreignId('peminjam_id')->nullable()->constrained('gurus')->nullOnDelete();
            $table->string('keperluan', 255);
            $table->string('tujuan', 255)->nullable();
            $table->foreignId('sopir_id')->nullable()->constrained('gurus')->nullOnDelete();
            $table->decimal('km_awal', 10, 1)->nullable();
            $table->decimal('km_akhir', 10, 1)->nullable();
            $table->time('jam_berangkat')->nullable();
            $table->time('jam_kembali')->nullable();
            $table->string('status', 20)->default('berjalan'); // berjalan | selesai
            $table->text('keterangan')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['tanggal']);
            $table->index(['kendaraan_id']);
        });

        Schema::create('bjs_pencucian_kendaraans', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal')->useCurrent();
            $table->foreignId('kendaraan_id')->constrained('bjs_kendaraans');
            $table->string('jenis_cuci', 20)->default('full'); // luar | dalam | full
            $table->string('kategori_tempat', 20)->default('eksternal'); // internal | eksternal
            $table->string('nama_tempat_cuci', 100)->nullable();
            $table->decimal('biaya', 15, 2)->default(0);
            $table->foreignId('petugas_id')->nullable()->constrained('gurus')->nullOnDelete();
            $table->string('bukti_kwitansi', 255)->nullable();
            $table->text('keterangan')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['tanggal']);
            $table->index(['kendaraan_id']);
        });

        DB::table('bjs_jenis_perbaikans')->insert([
            [
                'kode' => 'servis_ringan',
                'nama' => 'Servis Ringan',
                'keterangan' => 'Perawatan berkala ringan.',
                'urutan' => 1,
                'aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode' => 'ganti_oli',
                'nama' => 'Ganti Oli',
                'keterangan' => 'Penggantian oli mesin & filter.',
                'urutan' => 2,
                'aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode' => 'tune_up',
                'nama' => 'Tune Up',
                'keterangan' => 'Penyetelan mesin berkelanjutan.',
                'urutan' => 3,
                'aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode' => 'perbaikan_berat',
                'nama' => 'Perbaikan Berat',
                'keterangan' => 'Perbaikan mesin / transmisi / bodi besar.',
                'urutan' => 4,
                'aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode' => 'spooring_balancing',
                'nama' => 'Spooring & Balancing',
                'keterangan' => 'Penyeimbangan roda & kesejajaran.',
                'urutan' => 5,
                'aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode' => 'ac',
                'nama' => 'Service AC',
                'keterangan' => 'Perawatan dan perbaikan AC.',
                'urutan' => 6,
                'aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('bjs_pencucian_kendaraans');
        Schema::dropIfExists('bjs_pemakaian_kendaraans');
        Schema::dropIfExists('bjs_kegiatan_sopirs');
        Schema::dropIfExists('bjs_perbengkelans');
        Schema::dropIfExists('bjs_jenis_perbaikans');
        Schema::dropIfExists('bjs_kendaraans');
    }
};