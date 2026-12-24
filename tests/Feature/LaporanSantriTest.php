<?php

namespace Tests\Feature;

use App\Filament\Pages\LaporanDataSantri;
use App\Filament\Resources\Santris\Pages\ListSantris;
use App\Filament\Widgets\LaporanSantriPelajarChart;
use App\Filament\Widgets\LaporanSantriStats;
use App\Filament\Widgets\LaporanSantriStatusChart;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Livewire\Livewire;
use Tests\TestCase;

class LaporanSantriTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('statuses', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->timestamps();
        });

        Schema::create('pelajars', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->timestamps();
        });

        Schema::create('santris', function (Blueprint $table) {
            $table->id();
            $table->string('nis')->nullable();
            $table->string('nama')->nullable();
            $table->foreignId('status_id')->nullable();
            $table->foreignId('pelajar_id')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->integer('umur')->nullable();
            $table->string('asal')->nullable();
            $table->string('wali')->nullable();
            $table->string('nomor_hp')->nullable();
            $table->string('rfid')->nullable();
            $table->string('rfid_status')->nullable();
            $table->string('qrcode')->nullable();
            $table->string('qrcode_status')->nullable();
            $table->string('foto')->nullable();
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });
    }

    public function test_laporan_page_renders(): void
    {
        Livewire::test(LaporanDataSantri::class)->assertSuccessful();
    }

    public function test_santri_list_page_renders(): void
    {
        Livewire::test(ListSantris::class)->assertSuccessful();
    }

    public function test_laporan_widgets_render(): void
    {
        Livewire::test(LaporanSantriStats::class)->assertSuccessful();
        Livewire::test(LaporanSantriStatusChart::class)->assertSuccessful();
        Livewire::test(LaporanSantriPelajarChart::class)->assertSuccessful();
    }
}
