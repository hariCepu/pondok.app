<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pertamanan_lokasis', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100);
            $table->string('jenis_lokasi', 30)->default('green_house'); // green_house | lahan_terbuka | kebun
            $table->string('luas', 50)->nullable();
            $table->text('lokasi_detail')->nullable();
            $table->boolean('aktif')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('pertamanan_kegiatans', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal')->useCurrent();
            $table->foreignId('lokasi_id')->constrained('pertamanan_lokasis');
            $table->string('jenis_kegiatan', 40)->default('penanaman'); // penanaman | perawatan | pemupukan | penyiraman | panen | lainnya
            $table->string('nama_tanaman', 100)->nullable();
            $table->string('petugas', 150)->nullable();
            $table->time('jam_mulai')->nullable();
            $table->time('jam_selesai')->nullable();
            $table->text('uraian')->nullable();
            $table->string('dokumentasi', 255)->nullable();
            $table->text('keterangan')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['tanggal']);
            $table->index(['lokasi_id']);
        });

        Schema::create('pertamanan_hasils', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal')->useCurrent();
            $table->foreignId('lokasi_id')->nullable()->constrained('pertamanan_lokasis')->nullOnDelete();
            $table->string('kategori', 30)->default('perkebunan'); // perkebunan | peternakan | perikanan
            $table->string('nama_hasil', 150);
            $table->decimal('jumlah', 12, 2)->nullable();
            $table->string('satuan', 30)->nullable();
            $table->decimal('harga_jual', 15, 2)->default(0);
            $table->decimal('total', 15, 2)->default(0);
            $table->text('keterangan')->nullable();
            $table->string('dokumentasi', 255)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['tanggal']);
            $table->index(['kategori']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pertamanan_hasils');
        Schema::dropIfExists('pertamanan_kegiatans');
        Schema::dropIfExists('pertamanan_lokasis');
    }
};
