<?php

namespace Tests\Feature;

use App\Filament\Pages\Dashboard;
use App\Filament\Pages\DashboardKamarTamu;
use App\Filament\Pages\LaporanKamarTerisi;
use App\Filament\Widgets\AntrianMakanStats;
use App\Filament\Widgets\MonitoringKegiatanStats;
use App\Filament\Widgets\SantriPerluPerhatian;
use App\Models\User;
use Filament\Facades\Filament;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AdminPwaResponsiveTest extends TestCase
{
    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->createTables();

        $this->admin = User::create([
            'name' => 'Admin PWA',
            'email' => 'admin-pwa@test.local',
            'password' => 'password',
            'role' => 'admin',
        ]);

        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    protected function createTables(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('role')->default('admin');
            $table->json('menu_permissions')->nullable();
            $table->unsignedBigInteger('unit_ukp_id')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('tamus', function (Blueprint $table) {
            $table->id();
            $table->string('nama_tamu');
            $table->boolean('status_menginap')->default(false);
            $table->date('tanggal_kunjungan')->nullable();
            $table->timestamps();
        });

        Schema::create('tamu_rombongans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_rombongan');
            $table->string('status_kunjungan')->default('Menunggu');
            $table->timestamps();
        });

        Schema::create('kamar_transaksis', function (Blueprint $table) {
            $table->id();
            $table->string('status')->default('aktif');
            $table->timestamps();
        });
    }

    public function test_panel_admin_memakai_tema_hijau_sidebar_collapsible_dan_widget_lengkap(): void
    {
        $panel = Filament::getPanel('admin');

        $this->assertSame(Color::Green, $panel->getColors()['primary']);
        $this->assertTrue($panel->isSidebarCollapsibleOnDesktop());
        $this->assertStringContainsString('icons/logo.png', (string) $panel->getBrandLogo());
        $this->assertStringContainsString('favicon-32.png', (string) $panel->getFavicon());

        $widgets = $panel->getWidgets();
        $this->assertContains(AccountWidget::class, $widgets);
        $this->assertContains(FilamentInfoWidget::class, $widgets);
        $this->assertContains(AntrianMakanStats::class, $widgets);
        $this->assertContains(MonitoringKegiatanStats::class, $widgets);
        $this->assertContains(SantriPerluPerhatian::class, $widgets);

        $pages = $panel->getPages();
        $this->assertContains(Dashboard::class, $pages);
        $this->assertContains(DashboardKamarTamu::class, $pages);
        $this->assertContains(LaporanKamarTerisi::class, $pages);
    }

    public function test_dashboard_menampilkan_ringkasan_dari_data_nyata_dan_aset_pwa(): void
    {
        $this->actingAs($this->admin);

        DB::table('tamus')->insert([
            ['nama_tamu' => 'Tamu Satu', 'status_menginap' => 0, 'tanggal_kunjungan' => today()->toDateString(), 'created_at' => now(), 'updated_at' => now()],
            ['nama_tamu' => 'Tamu Dua', 'status_menginap' => 1, 'tanggal_kunjungan' => today()->toDateString(), 'created_at' => now(), 'updated_at' => now()],
            ['nama_tamu' => 'Tamu Lama', 'status_menginap' => 0, 'tanggal_kunjungan' => today()->subDay()->toDateString(), 'created_at' => now(), 'updated_at' => now()],
        ]);
        DB::table('tamu_rombongans')->insert([
            ['nama_rombongan' => 'Rombongan Masuk', 'status_kunjungan' => 'Masuk', 'created_at' => now(), 'updated_at' => now()],
            ['nama_rombongan' => 'Rombongan Selesai', 'status_kunjungan' => 'Selesai', 'created_at' => now(), 'updated_at' => now()],
        ]);
        DB::table('kamar_transaksis')->insert([
            ['status' => 'aktif', 'created_at' => now(), 'updated_at' => now()],
            ['status' => 'checkout', 'created_at' => now(), 'updated_at' => now()],
        ]);

        $overview = app(Dashboard::class)->getOverviewData();
        $stats = collect($overview['stats'])->keyBy('label');

        $this->assertSame(2, $stats['Tamu Hari Ini']['value']);
        $this->assertSame(1, $stats['Tamu Menginap']['value']);
        $this->assertSame(1, $stats['Rombongan Aktif']['value']);
        $this->assertSame(1, $stats['Kamar Terisi']['value']);

        $this->get('/admin')
            ->assertOk()
            ->assertSee('Sistem Informasi Pondok')
            ->assertSee('Selamat pagi')
            ->assertSee('Tamu Hari Ini')
            ->assertSee('Rombongan Aktif')
            ->assertSee('Kamar Terisi')
            ->assertSee('Install App')
            ->assertSee('Tampilan Aplikasi')
            ->assertSee('manifest.webmanifest')
            ->assertSee('theme-color')
            ->assertSee('pondok-admin.css', false)
            ->assertSee('pondok-admin.js', false);
    }

    public function test_manifest_service_worker_dan_halaman_offline_tersedia_dan_aman(): void
    {
        $manifestPath = public_path('manifest.webmanifest');
        $this->assertFileExists($manifestPath);

        $manifest = json_decode((string) file_get_contents($manifestPath), true);
        $this->assertIsArray($manifest);
        $this->assertSame('/admin', $manifest['start_url']);
        $this->assertSame('standalone', $manifest['display']);
        $this->assertSame('#166534', $manifest['theme_color']);
        $this->assertSame('Pondok App', $manifest['short_name']);
        $this->assertNotEmpty($manifest['icons']);

        $iconSizes = [];

        foreach ($manifest['icons'] as $icon) {
            $iconPath = public_path(ltrim($icon['src'], '/'));
            $this->assertFileExists($iconPath);
            $this->assertSame($icon['sizes'], implode('x', array_slice(getimagesize($iconPath), 0, 2)));
            $iconSizes[] = $icon['sizes'].':'.$icon['purpose'];
        }

        $this->assertContains('192x192:any', $iconSizes);
        $this->assertContains('512x512:any', $iconSizes);
        $this->assertContains('512x512:maskable', $iconSizes);

        $sw = (string) file_get_contents(public_path('sw.js'));
        $this->assertStringContainsString("request.mode === 'navigate'", $sw);
        $this->assertStringContainsString('/offline.html', $sw);
        $this->assertStringContainsString('SKIP_WAITING', $sw);
        $this->assertStringContainsString("path.startsWith('/admin')", $sw);
        $this->assertStringContainsString("path.startsWith('/livewire')", $sw);
        $this->assertStringContainsString("path.startsWith('/storage/')", $sw);
        $this->assertStringContainsString("response.headers.has('set-cookie')", $sw);

        $offlineHtml = (string) file_get_contents(public_path('offline.html'));
        $this->assertStringContainsString('Koneksi Tidak Tersedia', $offlineHtml);
        $this->assertStringContainsString('Mode Offline', $offlineHtml);
        $this->assertFileExists(public_path('css/pondok-admin.css'));
        $this->assertFileExists(public_path('js/pondok-admin.js'));
        $this->assertFileExists(public_path('favicon.ico'));
        $this->assertGreaterThan(0, filesize(public_path('favicon.ico')));
    }

    public function test_halaman_login_juga_memuat_manifest_dan_aset_pwa_tanpa_mengubah_autentikasi(): void
    {
        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('manifest.webmanifest')
            ->assertSee('apple-touch-icon')
            ->assertSee('pondok-admin.css', false)
            ->assertSee('pondok-admin.js', false);
    }
}
