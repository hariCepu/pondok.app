<?php

namespace Tests\Feature;

use App\Filament\Resources\Tamus\Pages\ScanQrcode;
use App\Models\Qrcode;
use App\Models\Tamu;
use App\Models\TamuRombongan;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Livewire\Livewire;
use Tests\TestCase;

class ScanQrcodeTest extends TestCase
{
    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->createTables();

        $this->admin = User::create([
            'name' => 'Admin Scan',
            'email' => 'admin-scan@test.local',
            'password' => 'password',
            'role' => 'admin',
        ]);

        $this->actingAs($this->admin);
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

        Schema::create('qrcodes', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->unsignedBigInteger('tamu_id')->nullable();
            $table->string('status')->nullable();
            $table->timestamp('generated_at')->nullable();
            $table->timestamps();
        });

        Schema::create('tamus', function (Blueprint $table) {
            $table->id();
            $table->string('nama_tamu');
            $table->string('nomor_hp')->nullable();
            $table->string('asal')->nullable();
            $table->string('jenis_kelamin')->nullable();
            $table->date('tanggal_kunjungan')->nullable();
            $table->time('jam_masuk')->nullable();
            $table->time('jam_keluar')->nullable();
            $table->text('keperluan')->nullable();
            $table->string('bertemu_dengan')->nullable();
            $table->boolean('status_menginap')->default(false);
            $table->string('jenis_identitas')->nullable();
            $table->string('nomor_identitas')->nullable();
            $table->string('kamar_tamu')->nullable();
            $table->unsignedBigInteger('kamar_id')->nullable();
            $table->unsignedBigInteger('kategori_tamu_id')->nullable();
            $table->date('tanggal_checkin')->nullable();
            $table->date('tanggal_checkout')->nullable();
            $table->integer('lama_menginap')->nullable();
            $table->string('kartu_akses')->nullable();
            $table->string('nomor_rfid')->nullable()->unique();
            $table->string('qrcode')->nullable()->unique();
            $table->string('status_kunjungan')->default('Menunggu');
            $table->text('catatan')->nullable();
            $table->string('foto')->nullable();
            $table->timestamps();
        });

        Schema::create('tamu_rombongans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('booking_kunjungan_id')->nullable();
            $table->string('nama_rombongan');
            $table->string('ketua_rombongan');
            $table->string('nomor_hp_ketua')->nullable();
            $table->string('asal')->nullable();
            $table->integer('jumlah_tamu')->default(1);
            $table->integer('jumlah_laki_dewasa')->default(0);
            $table->integer('jumlah_wanita_dewasa')->default(0);
            $table->integer('jumlah_anak_anak')->default(0);
            $table->boolean('status_menginap')->default(false);
            $table->unsignedBigInteger('kamar_id')->nullable();
            $table->date('tanggal_checkin')->nullable();
            $table->date('tanggal_checkout')->nullable();
            $table->integer('lama_menginap')->nullable();
            $table->string('kartu_akses')->nullable();
            $table->string('nomor_rfid')->nullable()->unique();
            $table->integer('jumlah_bus')->default(0);
            $table->integer('jumlah_mobil')->default(0);
            $table->text('nomor_polisi')->nullable();
            $table->json('kode_qrcodes')->nullable();
            $table->string('status_kunjungan')->default('Menunggu');
            $table->text('catatan')->nullable();
            $table->string('foto')->nullable();
            $table->timestamps();
        });
    }

    protected function buatTamuDenganQr(string $nama, string $code, string $status = 'Menunggu'): Tamu
    {
        Qrcode::create([
            'code' => $code,
            'status' => 'aktif',
            'generated_at' => now(),
        ]);

        return Tamu::create([
            'nama_tamu' => $nama,
            'nomor_hp' => '081200006666',
            'asal' => 'Instansi Uji Scan',
            'keperluan' => 'Uji scan',
            'qrcode' => $code,
            'status_kunjungan' => $status,
        ]);
    }

    public function test_halaman_scan_dirender_dengan_panel_kamera_dan_tombol(): void
    {
        Livewire::test(ScanQrcode::class)
            ->assertSuccessful()
            ->assertSee('Scan QR Via Kamera')
            ->assertSee('Mulai Scan')
            ->assertSee('Hentikan Scan')
            ->assertSee('Scan Ulang')
            ->assertSee('tamu-scan-video', false)
            ->assertSee('wire:ignore', false)
            ->assertSee('tamuQrScanner', false)
            ->assertSee('js/vendor/jsQR.min.js', false)
            ->assertSee('getUserMedia', false)
            ->assertSee('facingMode', false)
            ->assertSee('getTracks', false);
    }

    public function test_qr_tamu_pribadi_valid_check_in_lalu_check_out(): void
    {
        $tamu = $this->buatTamuDenganQr('Tamu Scan Pribadi', 'SCAN-PRIVATE-001');

        $component = Livewire::test(ScanQrcode::class)
            ->call('scanQrcode', 'SCAN-PRIVATE-001')
            ->assertSet('scanned', true)
            ->assertSet('scannedTamu.id', $tamu->id)
            ->assertDispatched('qr-scan-result', status: 'success');

        $tamu->refresh();
        $this->assertSame('Masuk', $tamu->status_kunjungan);
        $this->assertNotNull($tamu->jam_masuk);
        $this->assertNotNull($tamu->tanggal_kunjungan);
        $this->assertSame($tamu->id, Qrcode::where('code', 'SCAN-PRIVATE-001')->value('tamu_id'));
        $component->assertSee('Tamu Scan Pribadi')->assertSee('Masuk');

        Livewire::test(ScanQrcode::class)
            ->call('scanQrcode', 'SCAN-PRIVATE-001')
            ->assertSet('scanned', true)
            ->assertSet('scannedTamu.id', $tamu->id)
            ->assertDispatched('qr-scan-result', status: 'success');

        $tamu->refresh();
        $this->assertSame('Keluar', $tamu->status_kunjungan);
        $this->assertNotNull($tamu->tanggal_checkout);
        $this->assertNotNull($tamu->jam_keluar);
        $this->assertNull(Qrcode::where('code', 'SCAN-PRIVATE-001')->value('tamu_id'));
        $this->assertSame('aktif', Qrcode::where('code', 'SCAN-PRIVATE-001')->value('status'));
    }

    public function test_qr_valid_anggota_rombongan_dikenali_tanpa_mengubah_status(): void
    {
        Qrcode::create(['code' => 'SCAN-GROUP-001', 'status' => 'aktif']);
        $rombongan = TamuRombongan::create([
            'nama_rombongan' => 'Rombongan Scan',
            'ketua_rombongan' => 'Ketua Scan',
            'asal' => 'Bandung',
            'jumlah_tamu' => 3,
            'kode_qrcodes' => ['SCAN-GROUP-001'],
            'status_kunjungan' => 'Masuk',
        ]);

        Livewire::test(ScanQrcode::class)
            ->call('scanQrcode', 'SCAN-GROUP-001')
            ->assertSet('scanned', true)
            ->assertSet('scannedRombongan.id', $rombongan->id)
            ->assertSet('scannedTamu', null)
            ->assertDispatched('qr-scan-result', status: 'success')
            ->assertSee('Rombongan Scan')
            ->assertSee('VALID — ANGGOTA ROMBONGAN');

        $this->assertSame('Masuk', $rombongan->fresh()->status_kunjungan);
    }

    public function test_qr_tidak_dikenal_menampilkan_pesan_gagal(): void
    {
        Livewire::test(ScanQrcode::class)
            ->call('scanQrcode', 'QR-TIDAK-ADA')
            ->assertSet('scanned', true)
            ->assertSet('scannedTamu', null)
            ->assertSet('scannedQrcode', null)
            ->assertSet('scannedRombongan', null)
            ->assertDispatched('qr-scan-result', status: 'error')
            ->assertSee('QR tidak dikenal atau tidak valid.');
    }

    public function test_qr_tersedia_tanpa_tamu_menampilkan_pesan_belum_ada_tamu(): void
    {
        Qrcode::create(['code' => 'SCAN-UNASSIGNED-001', 'status' => 'aktif']);

        Livewire::test(ScanQrcode::class)
            ->call('scanQrcode', 'SCAN-UNASSIGNED-001')
            ->assertSet('scanned', true)
            ->assertSet('scannedQrcode.code', 'SCAN-UNASSIGNED-001')
            ->assertSet('scannedTamu', null)
            ->assertDispatched('qr-scan-result', status: 'error')
            ->assertSee('QR Code tersedia, belum ada tamu.');
    }

    public function test_qr_kosong_ditolak(): void
    {
        Livewire::test(ScanQrcode::class)
            ->call('scanQrcode', '')
            ->assertSet('scanned', false)
            ->assertDispatched('scan-error')
            ->assertDispatched('qr-scan-result', status: 'error');
    }
}
