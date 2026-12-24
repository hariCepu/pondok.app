<?php

namespace Database\Seeders;

use App\Models\KategoriTamu;
use App\Models\Pengaturan;
use App\Models\StatusKamar;
use App\Models\TipeKamar;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::firstOrCreate(
            ['email' => 'test@example.com'],
            ['name' => 'Test User', 'password' => bcrypt('password')]
        );

        foreach (['VIP', 'Biasa'] as $nama) {
            TipeKamar::firstOrCreate(['nama' => $nama]);
        }

        $statuses = [
            ['nama' => 'Kosong', 'warna' => '#22c55e'],
            ['nama' => 'Ada Tamu', 'warna' => '#3b82f6'],
            ['nama' => 'Sudah Dibersihkan', 'warna' => '#a855f7'],
            ['nama' => 'Belum Dibersihkan', 'warna' => '#ef4444'],
        ];

        foreach ($statuses as $status) {
            StatusKamar::firstOrCreate(['nama' => $status['nama']], ['warna' => $status['warna']]);
        }

        foreach (['Umum', 'Santri', 'Keluarga', 'Instansi'] as $nama) {
            KategoriTamu::firstOrCreate(['nama' => $nama]);
        }

        Pengaturan::firstOrCreate(['key' => 'site_title'],      ['value' => 'PONDPES MINHAAJURROSYIDIIN']);
        Pengaturan::firstOrCreate(['key' => 'subtitle_text'],   ['value' => 'NAMA : APLIKASI MANAGEMEN PONDOK']);
        Pengaturan::firstOrCreate(['key' => 'bg_color'],        ['value' => '#0f172a']);
        Pengaturan::firstOrCreate(['key' => 'card_bg_color'],   ['value' => 'rgba(255,255,255,0.05)']);
        Pengaturan::firstOrCreate(['key' => 'font_family'],     ['value' => 'Inter, system-ui, sans-serif']);
        Pengaturan::firstOrCreate(['key' => 'logo_url'],        ['value' => '']);
        Pengaturan::firstOrCreate(['key' => 'stat_label_color'],    ['value' => '#9ca3af']);
        Pengaturan::firstOrCreate(['key' => 'stat_label_size'],     ['value' => '14']);
        Pengaturan::firstOrCreate(['key' => 'stat_label_font'],     ['value' => 'Inter, system-ui, sans-serif']);
        Pengaturan::firstOrCreate(['key' => 'stat_value_color'],    ['value' => '#ffffff']);
        Pengaturan::firstOrCreate(['key' => 'stat_value_size'],     ['value' => '36']);
        Pengaturan::firstOrCreate(['key' => 'stat_value_font'],     ['value' => 'Inter, system-ui, sans-serif']);
        Pengaturan::firstOrCreate(['key' => 'section_title_color'], ['value' => '#ffffff']);
        Pengaturan::firstOrCreate(['key' => 'section_title_size'],  ['value' => '18']);
        Pengaturan::firstOrCreate(['key' => 'running_text_color'],  ['value' => '#e5e7eb']);
        Pengaturan::firstOrCreate(['key' => 'chart_color_1'],       ['value' => '#3b82f6']);
        Pengaturan::firstOrCreate(['key' => 'chart_color_2'],       ['value' => '#34d399']);
        Pengaturan::firstOrCreate(['key' => 'chart_color_3'],       ['value' => '#8b5cf6']);
        Pengaturan::firstOrCreate(['key' => 'chart_pie_color_1'],   ['value' => '#3b82f6']);
        Pengaturan::firstOrCreate(['key' => 'chart_pie_color_2'],   ['value' => '#8b5cf6']);
        Pengaturan::firstOrCreate(['key' => 'chart_label_color'],   ['value' => 'rgba(255,255,255,0.5)']);
        Pengaturan::firstOrCreate(['key' => 'chart_label_size'],    ['value' => '12']);
        Pengaturan::firstOrCreate(['key' => 'chart_legend_color'],  ['value' => 'rgba(255,255,255,0.7)']);
        Pengaturan::firstOrCreate(['key' => 'chart_legend_size'],   ['value' => '13']);
        Pengaturan::firstOrCreate(['key' => 'running_text_size'],   ['value' => '14']);
        Pengaturan::firstOrCreate(['key' => 'running_text_font'],   ['value' => 'Inter, system-ui, sans-serif']);
        Pengaturan::firstOrCreate(['key' => 'subtitle_color'], ['value' => '#ef4444']);
        Pengaturan::firstOrCreate(['key' => 'subtitle_size'],  ['value' => '16']);
        Pengaturan::firstOrCreate(['key' => 'subtitle_font'],  ['value' => 'Inter, system-ui, sans-serif']);
        Pengaturan::firstOrCreate(['key' => 'datetime_color'], ['value' => '#9ca3af']);
        Pengaturan::firstOrCreate(['key' => 'datetime_size'],  ['value' => '14']);
        Pengaturan::firstOrCreate(['key' => 'datetime_font'],  ['value' => 'Inter, system-ui, sans-serif']);
        Pengaturan::firstOrCreate(['key' => 'time_color'],     ['value' => '#6b7280']);
        Pengaturan::firstOrCreate(['key' => 'time_size'],      ['value' => '12']);
        Pengaturan::firstOrCreate(['key' => 'time_font'],      ['value' => 'Inter, system-ui, sans-serif']);
        Pengaturan::firstOrCreate(['key' => 'gallery_images'], ['value' => '[]']);
        Pengaturan::firstOrCreate(['key' => 'logo_size'],     ['value' => '48']);
        Pengaturan::firstOrCreate(['key' => 'youtube_url'],   ['value' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ']);
        Pengaturan::firstOrCreate(['key' => 'running_text'],  ['value' => 'Selamat datang di PONDPES MINHAAJURROSYIDIIN. Pondok Pesantren Modern yang mencetak generasi berakhlak mulia, berilmu amaliyah, dan beramal ilmiyah.']);

        $this->call(MonitoringKegiatanSeeder::class);
        $this->call(UkpSeeder::class);
    }
}
