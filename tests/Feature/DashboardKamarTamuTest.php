<?php

namespace Tests\Feature;

use App\Filament\Pages\DashboardKamarTamu;
use App\Models\Kamar;
use App\Models\KamarTransaksi;
use App\Models\KategoriTamu;
use App\Models\StatusKamar;
use App\Models\Tamu;
use App\Models\TamuRombongan;
use App\Models\TipeKamar;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Livewire\Livewire;
use Tests\TestCase;

class DashboardKamarTamuTest extends TestCase
{
    protected User $admin;

    protected StatusKamar $statusKosong;

    protected StatusKamar $statusAdaTamu;

    protected StatusKamar $statusBelumDibersihkan;

    protected StatusKamar $statusPerawatan;

    protected StatusKamar $statusSudahDibersihkan;

    protected TipeKamar $tipeVip;

    protected KategoriTamu $kategoriUmum;

    protected function setUp(): void
    {
        parent::setUp();

        $this->createTables();

        $this->admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@test.local',
            'password' => 'password',
            'role' => 'admin',
        ]);

        $this->statusKosong = StatusKamar::create(['nama' => 'Kosong', 'warna' => '#22c55e']);
        $this->statusAdaTamu = StatusKamar::create(['nama' => 'Ada Tamu', 'warna' => '#3b82f6']);
        $this->statusBelumDibersihkan = StatusKamar::create(['nama' => 'Belum Dibersihkan', 'warna' => '#ef4444']);
        $this->statusPerawatan = StatusKamar::create(['nama' => 'Perawatan', 'warna' => '#f97316']);
        $this->statusSudahDibersihkan = StatusKamar::create(['nama' => 'Sudah Dibersihkan', 'warna' => '#a855f7']);

        $this->tipeVip = TipeKamar::create(['nama' => 'VIP']);
        $this->kategoriUmum = KategoriTamu::create(['nama' => 'Umum']);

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

        Schema::create('status_kamars', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('warna')->nullable();
            $table->timestamps();
        });

        Schema::create('tipe_kamars', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->timestamps();
        });

        Schema::create('kategori_tamus', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->timestamps();
        });

        Schema::create('kamars', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kamar');
            $table->unsignedBigInteger('tipe_kamar_id');
            $table->unsignedBigInteger('status_kamar_id')->nullable();
            $table->unsignedBigInteger('kategori_tamu_id')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        Schema::create('qrcodes', function (Blueprint $table) {
            $table->id();
            $table->string('code');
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

        $migration = require database_path('migrations/2026_12_25_000001_create_kamar_transaksis_table.php');
        $migration->up();
    }

    protected function buatKamar(string $nama, ?StatusKamar $status = null, ?TipeKamar $tipe = null, ?KategoriTamu $kategori = null): Kamar
    {
        return Kamar::create([
            'nama_kamar' => $nama,
            'tipe_kamar_id' => ($tipe ?? $this->tipeVip)->id,
            'status_kamar_id' => ($status ?? $this->statusKosong)->id,
            'kategori_tamu_id' => ($kategori ?? $this->kategoriUmum)->id,
            'keterangan' => 'Test kamar',
        ]);
    }

    protected function buatTamu(string $nama): Tamu
    {
        return Tamu::create([
            'nama_tamu' => $nama,
            'asal' => 'Instansi Test',
            'kategori_tamu_id' => $this->kategoriUmum->id,
            'status_kunjungan' => 'Menunggu',
        ]);
    }

    protected function checkInPribadi(Kamar $kamar, Tamu $tamu, array $override = []): void
    {
        Livewire::test(DashboardKamarTamu::class)
            ->call('openCheckInModal', $kamar->id)
            ->set('kamar_id', $kamar->id)
            ->set('jenis_kamar_id', $kamar->id)
            ->set('tipe_kamar_id', $this->tipeVip->id)
            ->set('kategori_tamu_id', $this->kategoriUmum->id)
            ->set('jenis_tamu', 'pribadi')
            ->set('tamu_id', $tamu->id)
            ->set('tanggal_checkin', $override['tanggal_checkin'] ?? '2026-12-25')
            ->set('tanggal_rencana_checkout', $override['tanggal_rencana_checkout'] ?? '2026-12-27')
            ->set('jumlah_penghuni', $override['jumlah_penghuni'] ?? 1)
            ->set('keterangan', $override['keterangan'] ?? 'Check-in test')
            ->call('submitCheckIn')
            ->assertHasNoErrors();
    }

    public function test_dashboard_dapat_dirender_dan_menampilkan_master_data(): void
    {
        $kamar = $this->buatKamar('KAMAR TEST 1');

        $component = Livewire::test(DashboardKamarTamu::class)
            ->assertSuccessful()
            ->assertSee('Dashboard Check-In & Check-Out Kamar Tamu')
            ->assertSee('Total Kamar')
            ->assertSee('Kamar Tersedia')
            ->assertSee('Kamar Terisi')
            ->assertSee('Kamar Belum Ready')
            ->assertSee('Kamar Dalam Perawatan')
            ->assertSee('Total Check-In Hari Ini')
            ->assertSee('Total Check-Out Hari Ini')
            ->assertSee('FILTER & PENCARIAN KAMAR')
            ->assertSee('PANEL STATUS KAMAR')
            ->assertSee('RIWAYAT CHECK-IN')
            ->assertSee('RIWAYAT CHECK-OUT');

        $data = $component->instance()->getData();

        $this->assertTrue($data['statusKamarList']->contains('nama', 'Kosong'));
        $this->assertTrue($data['tipeKamarList']->contains('nama', 'VIP'));
        $this->assertTrue($data['kategoriTamuList']->contains('nama', 'Umum'));
        $this->assertTrue($data['kamarList']->contains('nama_kamar', 'KAMAR TEST 1'));
        $this->assertSame(1, $data['totalKamar']);
        $this->assertSame(1, $data['kamarTersedia']);
        $this->assertSame(0, $data['kamarTerisi']);
        $this->assertSame(0, $data['kamarPerawatan']);
    }

    public function test_check_in_pribadi_berhasil_dan_mencegah_kamar_ganda(): void
    {
        $kamar = $this->buatKamar('KAMAR PRIBADI 1');
        $tamu = $this->buatTamu('Tamu Pribadi Satu');

        $this->checkInPribadi($kamar, $tamu, [
            'tanggal_checkin' => '2026-12-25',
            'tanggal_rencana_checkout' => '2026-12-28',
            'jumlah_penghuni' => 2,
            'keterangan' => 'Kunjungan keluarga',
        ]);

        $transaksi = KamarTransaksi::firstOrFail();

        $this->assertSame('aktif', $transaksi->status);
        $this->assertSame($kamar->id, $transaksi->kamar_id);
        $this->assertSame($tamu->id, $transaksi->tamu_id);
        $this->assertSame('pribadi', $transaksi->jenis_tamu);
        $this->assertSame('KAMAR PRIBADI 1', $transaksi->nama_kamar);
        $this->assertSame('Tamu Pribadi Satu', $transaksi->nama_tamu);
        $this->assertSame($this->admin->id, $transaksi->petugas_checkin_id);
        $this->assertSame(2, $transaksi->jumlah_penghuni);
        $this->assertSame(3, $transaksi->lama_menginap);
        $this->assertSame('2026-12-25', $transaksi->tanggal_checkin?->toDateString());
        $this->assertSame('2026-12-28', $transaksi->tanggal_rencana_checkout?->toDateString());

        $kamar->refresh();
        $tamu->refresh();

        $this->assertSame($this->statusAdaTamu->id, $kamar->status_kamar_id);
        $this->assertSame($kamar->id, $tamu->kamar_id);
        $this->assertTrue($tamu->status_menginap);
        $this->assertSame('Menginap', $tamu->status_kunjungan);
        $this->assertSame('2026-12-25', $tamu->tanggal_checkin?->toDateString());
        $this->assertSame('2026-12-28', $tamu->tanggal_checkout?->toDateString());

        // Simulasi status kamar masih Kosong tetapi sudah ada transaksi aktif.
        $kamar->update(['status_kamar_id' => $this->statusKosong->id]);
        $tamuLain = $this->buatTamu('Tamu Kedua');

        Livewire::test(DashboardKamarTamu::class)
            ->call('openCheckInModal', $kamar->id)
            ->set('kamar_id', $kamar->id)
            ->set('jenis_kamar_id', $kamar->id)
            ->set('tipe_kamar_id', $this->tipeVip->id)
            ->set('kategori_tamu_id', $this->kategoriUmum->id)
            ->set('jenis_tamu', 'pribadi')
            ->set('tamu_id', $tamuLain->id)
            ->set('tanggal_checkin', '2026-12-25')
            ->set('tanggal_rencana_checkout', '2026-12-26')
            ->call('submitCheckIn')
            ->assertHasErrors(['kamar_id']);

        $this->assertSame(1, KamarTransaksi::count());
    }

    public function test_check_in_rombongan_dan_check_out_menyimpan_riwayat(): void
    {
        $kamar = $this->buatKamar('KAMAR ROMBONGAN 1');
        $rom = TamuRombongan::create([
            'nama_rombongan' => 'Rombongan Test',
            'ketua_rombongan' => 'Ketua Test',
            'asal' => 'Instansi Test',
            'jumlah_tamu' => 12,
            'status_kunjungan' => 'Menunggu',
        ]);

        Livewire::test(DashboardKamarTamu::class)
            ->call('openCheckInModal', $kamar->id)
            ->set('kamar_id', $kamar->id)
            ->set('jenis_kamar_id', $kamar->id)
            ->set('tipe_kamar_id', $this->tipeVip->id)
            ->set('kategori_tamu_id', $this->kategoriUmum->id)
            ->set('jenis_tamu', 'rombongan')
            ->set('tamu_rombongan_id', $rom->id)
            ->set('tanggal_checkin', '2026-12-25')
            ->set('tanggal_rencana_checkout', '2026-12-26')
            ->set('jumlah_penghuni', 12)
            ->call('submitCheckIn')
            ->assertHasNoErrors();

        $transaksi = KamarTransaksi::firstOrFail();

        $this->assertSame('rombongan', $transaksi->jenis_tamu);
        $this->assertSame($rom->id, $transaksi->tamu_rombongan_id);
        $this->assertSame('Rombongan Test', $transaksi->nama_tamu);
        $this->assertSame(12, $transaksi->jumlah_penghuni);

        $rom->refresh();
        $kamar->refresh();

        $this->assertSame($kamar->id, $rom->kamar_id);
        $this->assertTrue($rom->status_menginap);
        $this->assertSame('Masuk', $rom->status_kunjungan);
        $this->assertSame($this->statusAdaTamu->id, $kamar->status_kamar_id);

        Livewire::test(DashboardKamarTamu::class)
            ->call('openCheckOutModal', $transaksi->id)
            ->set('tanggal_checkout', '2026-12-27')
            ->set('keterangan_checkout', 'Check-out selesai')
            ->call('submitCheckOut')
            ->assertHasNoErrors();

        $transaksi->refresh();
        $rom->refresh();
        $kamar->refresh();

        $this->assertSame('checkout', $transaksi->status);
        $this->assertSame('2026-12-27', $transaksi->tanggal_checkout?->toDateString());
        $this->assertSame(2, $transaksi->lama_menginap);
        $this->assertSame($this->admin->id, $transaksi->petugas_checkout_id);
        $this->assertSame('Check-out selesai', $transaksi->keterangan);
        $this->assertNotNull($transaksi->checked_out_at);

        $this->assertFalse($rom->status_menginap);
        $this->assertNull($rom->kamar_id);
        $this->assertSame('Selesai', $rom->status_kunjungan);
        $this->assertSame('2026-12-27', $rom->tanggal_checkout?->toDateString());
        $this->assertSame(2, $rom->lama_menginap);
        $this->assertSame($this->statusKosong->id, $kamar->status_kamar_id);
        $this->assertSame(1, KamarTransaksi::count());
    }

    public function test_check_out_pribadi_dan_validasi_tanggal(): void
    {
        $kamar = $this->buatKamar('KAMAR PRIBADI 2');
        $tamu = $this->buatTamu('Tamu Pribadi Dua');
        $this->checkInPribadi($kamar, $tamu, [
            'tanggal_checkin' => '2026-12-25',
            'tanggal_rencana_checkout' => '2026-12-26',
        ]);

        $transaksi = KamarTransaksi::firstOrFail();

        Livewire::test(DashboardKamarTamu::class)
            ->call('openCheckOutModal', $transaksi->id)
            ->set('tanggal_checkout', '2026-12-20')
            ->call('submitCheckOut')
            ->assertHasErrors(['tanggal_checkout']);

        Livewire::test(DashboardKamarTamu::class)
            ->call('openCheckOutModal', $transaksi->id)
            ->set('tanggal_checkout', '2026-12-26')
            ->call('submitCheckOut')
            ->assertHasNoErrors();

        $transaksi->refresh();
        $tamu->refresh();
        $kamar->refresh();

        $this->assertSame('checkout', $transaksi->status);
        $this->assertSame(1, $transaksi->lama_menginap);
        $this->assertFalse($tamu->status_menginap);
        $this->assertNull($tamu->kamar_id);
        $this->assertSame('Keluar', $tamu->status_kunjungan);
        $this->assertSame($this->statusKosong->id, $kamar->status_kamar_id);
    }

    public function test_validasi_check_in_tanggal_kamar_dan_tamu(): void
    {
        $kamarPerawatan = $this->buatKamar('KAMAR PERAWATAN', $this->statusPerawatan);
        $tamu = $this->buatTamu('Tamu Validasi');

        Livewire::test(DashboardKamarTamu::class)
            ->call('openCheckInModal', $kamarPerawatan->id)
            ->set('kamar_id', $kamarPerawatan->id)
            ->set('jenis_kamar_id', $kamarPerawatan->id)
            ->set('tipe_kamar_id', $this->tipeVip->id)
            ->set('kategori_tamu_id', $this->kategoriUmum->id)
            ->set('jenis_tamu', 'pribadi')
            ->set('tamu_id', $tamu->id)
            ->set('tanggal_checkin', '2026-12-25')
            ->set('tanggal_rencana_checkout', '2026-12-26')
            ->call('submitCheckIn')
            ->assertHasErrors(['kamar_id']);

        $kamarKosong = $this->buatKamar('KAMAR KOSONG VALIDASI');

        Livewire::test(DashboardKamarTamu::class)
            ->call('openCheckInModal', $kamarKosong->id)
            ->set('kamar_id', $kamarKosong->id)
            ->set('jenis_kamar_id', $kamarKosong->id)
            ->set('tipe_kamar_id', $this->tipeVip->id)
            ->set('kategori_tamu_id', $this->kategoriUmum->id)
            ->set('jenis_tamu', 'pribadi')
            ->set('tamu_id', $tamu->id)
            ->set('tanggal_checkin', '2026-12-25')
            ->set('tanggal_rencana_checkout', '2026-12-24')
            ->call('submitCheckIn')
            ->assertHasErrors(['tanggal_rencana_checkout']);

        Livewire::test(DashboardKamarTamu::class)
            ->call('openCheckInModal', $kamarKosong->id)
            ->set('kamar_id', $kamarKosong->id)
            ->set('jenis_kamar_id', $kamarKosong->id)
            ->set('tipe_kamar_id', $this->tipeVip->id)
            ->set('kategori_tamu_id', $this->kategoriUmum->id)
            ->set('jenis_tamu', 'pribadi')
            ->set('tamu_id', 999999)
            ->set('tanggal_checkin', '2026-12-25')
            ->set('tanggal_rencana_checkout', '2026-12-26')
            ->call('submitCheckIn')
            ->assertHasErrors(['tamu_id']);

        $this->assertSame(0, KamarTransaksi::count());
    }

    public function test_filter_dan_pencarian_kamar(): void
    {
        $tipeBiasa = TipeKamar::create(['nama' => 'Biasa']);
        $kategoriVip = KategoriTamu::create(['nama' => 'VVIP']);

        $kamarA = $this->buatKamar('KAMAR ALPHA', $this->statusKosong, $this->tipeVip, $this->kategoriUmum);
        $kamarB = $this->buatKamar('KAMAR BETA', $this->statusAdaTamu, $tipeBiasa, $kategoriVip);

        $tamu = $this->buatTamu('Penghuni Beta');
        $transaksi = KamarTransaksi::create([
            'kamar_id' => $kamarB->id,
            'nama_kamar' => $kamarB->nama_kamar,
            'jenis_tamu' => 'pribadi',
            'tamu_id' => $tamu->id,
            'nama_tamu' => 'Penghuni Beta',
            'kategori_tamu_id' => $kategoriVip->id,
            'tipe_kamar_id' => $tipeBiasa->id,
            'tanggal_checkin' => '2026-12-20',
            'tanggal_rencana_checkout' => '2026-12-23',
            'jumlah_penghuni' => 1,
            'status' => 'aktif',
            'petugas_checkin_id' => $this->admin->id,
            'checked_in_at' => now(),
        ]);

        $test = Livewire::test(DashboardKamarTamu::class)
            ->set('filterStatus', (string) $this->statusKosong->id);
        $this->assertSame(['KAMAR ALPHA'], $test->instance()->getData()['kamar']->pluck('nama_kamar')->all());

        $test->call('resetFilters')->set('filterTipeKamar', (string) $tipeBiasa->id);
        $this->assertSame(['KAMAR BETA'], $test->instance()->getData()['kamar']->pluck('nama_kamar')->all());

        $test->call('resetFilters')->set('filterKategoriTamu', (string) $kategoriVip->id);
        $this->assertSame(['KAMAR BETA'], $test->instance()->getData()['kamar']->pluck('nama_kamar')->all());

        $test->call('resetFilters')->set('filterJenisKamar', (string) $kamarA->id);
        $this->assertSame(['KAMAR ALPHA'], $test->instance()->getData()['kamar']->pluck('nama_kamar')->all());

        $test->call('resetFilters')->set('filterTanggalCheckin', '2026-12-20');
        $this->assertSame(['KAMAR BETA'], $test->instance()->getData()['kamar']->pluck('nama_kamar')->all());

        $test->call('resetFilters')->set('filterTanggalCheckout', '2026-12-23');
        $this->assertSame(['KAMAR BETA'], $test->instance()->getData()['kamar']->pluck('nama_kamar')->all());

        $test->call('resetFilters')->set('search', 'Penghuni Beta');
        $this->assertSame(['KAMAR BETA'], $test->instance()->getData()['kamar']->pluck('nama_kamar')->all());

        $test->call('resetFilters');
        $this->assertSame(['KAMAR ALPHA', 'KAMAR BETA'], $test->instance()->getData()['kamar']->pluck('nama_kamar')->all());
    }

    public function test_check_in_hanya_diizinkan_untuk_kamar_ready(): void
    {
        $kamarBelumReady = $this->buatKamar('KAMAR BELUM READY', $this->statusBelumDibersihkan);
        $kamarReady = $this->buatKamar('KAMAR READY', $this->statusSudahDibersihkan);
        $tamu = $this->buatTamu('Tamu Ready Test');

        Livewire::test(DashboardKamarTamu::class)
            ->call('openCheckInModal', $kamarBelumReady->id)
            ->set('kamar_id', $kamarBelumReady->id)
            ->set('jenis_kamar_id', $kamarBelumReady->id)
            ->set('tipe_kamar_id', $this->tipeVip->id)
            ->set('kategori_tamu_id', $this->kategoriUmum->id)
            ->set('jenis_tamu', 'pribadi')
            ->set('tamu_id', $tamu->id)
            ->set('tanggal_checkin', '2026-12-25')
            ->set('tanggal_rencana_checkout', '2026-12-26')
            ->call('submitCheckIn')
            ->assertHasErrors(['kamar_id']);

        $this->assertSame(0, KamarTransaksi::count());

        $this->checkInPribadi($kamarReady, $tamu, [
            'tanggal_checkin' => '2026-12-25',
            'tanggal_rencana_checkout' => '2026-12-26',
        ]);

        $transaksi = KamarTransaksi::firstOrFail();
        $this->assertSame('aktif', $transaksi->status);
        $this->assertSame($this->statusAdaTamu->id, $kamarReady->fresh()->status_kamar_id);

        Livewire::test(DashboardKamarTamu::class)
            ->call('openCheckOutModal', $transaksi->id)
            ->set('tanggal_checkout', '2026-12-26')
            ->call('submitCheckOut')
            ->assertHasNoErrors();

        $this->assertSame($this->statusKosong->id, $kamarReady->fresh()->status_kamar_id);
    }

    public function test_statistik_berasal_dari_database(): void
    {
        $this->buatKamar('KAMAR A', $this->statusKosong);
        $this->buatKamar('KAMAR B', $this->statusAdaTamu);
        $this->buatKamar('KAMAR C', $this->statusBelumDibersihkan);
        $this->buatKamar('KAMAR D', $this->statusPerawatan);
        $this->buatKamar('KAMAR E', $this->statusSudahDibersihkan);

        $tamu1 = $this->buatTamu('Tamu Checkin Hari Ini');
        $tamu2 = $this->buatTamu('Tamu Checkout Hari Ini');

        KamarTransaksi::create([
            'kamar_id' => 1,
            'nama_kamar' => 'KAMAR A',
            'jenis_tamu' => 'pribadi',
            'tamu_id' => $tamu1->id,
            'nama_tamu' => $tamu1->nama_tamu,
            'kategori_tamu_id' => $this->kategoriUmum->id,
            'tipe_kamar_id' => $this->tipeVip->id,
            'tanggal_checkin' => today()->toDateString(),
            'tanggal_rencana_checkout' => today()->addDay()->toDateString(),
            'jumlah_penghuni' => 1,
            'status' => 'aktif',
            'petugas_checkin_id' => $this->admin->id,
            'checked_in_at' => now(),
        ]);

        KamarTransaksi::create([
            'kamar_id' => 2,
            'nama_kamar' => 'KAMAR B',
            'jenis_tamu' => 'pribadi',
            'tamu_id' => $tamu2->id,
            'nama_tamu' => $tamu2->nama_tamu,
            'kategori_tamu_id' => $this->kategoriUmum->id,
            'tipe_kamar_id' => $this->tipeVip->id,
            'tanggal_checkin' => today()->subDay()->toDateString(),
            'tanggal_checkout' => today()->toDateString(),
            'jumlah_penghuni' => 1,
            'status' => 'checkout',
            'petugas_checkin_id' => $this->admin->id,
            'petugas_checkout_id' => $this->admin->id,
            'checked_in_at' => now()->subDay(),
            'checked_out_at' => now(),
        ]);

        $data = Livewire::test(DashboardKamarTamu::class)->instance()->getData();

        $this->assertSame(5, $data['totalKamar']);
        $this->assertSame(2, $data['kamarTersedia']);
        $this->assertSame(1, $data['kamarTerisi']);
        $this->assertSame(1, $data['kamarBelumReady']);
        $this->assertSame(1, $data['kamarPerawatan']);
        $this->assertSame(
            $data['totalKamar'],
            $data['kamarTersedia'] + $data['kamarTerisi'] + $data['kamarBelumReady'] + $data['kamarPerawatan']
        );
        $this->assertSame(1, $data['checkinHariIni']);
        $this->assertSame(1, $data['checkoutHariIni']);
        $this->assertCount(2, $data['riwayatCheckin']);
        $this->assertCount(1, $data['riwayatCheckout']);
    }

    public function test_halaman_terdaftar_di_panel_dan_menu_tampil_dengan_label_sesuai(): void
    {
        $this->assertTrue(route('filament.admin.pages.dashboard-kamar-tamu', [], false) === '/admin/dashboard-kamar-tamu');
        $this->assertContains(DashboardKamarTamu::class, Filament::getPanel('admin')->getPages());
        $this->assertSame('Dashboard Kamar Tamu', DashboardKamarTamu::getNavigationLabel());
        $this->assertSame('PENGUNJUNG', DashboardKamarTamu::getNavigationGroup());
        $this->assertTrue(DashboardKamarTamu::canAccess());

        $this->get('/admin/dashboard-kamar-tamu')
            ->assertOk()
            ->assertSee('Dashboard Check-In &amp; Check-Out Kamar Tamu', false);

        $this->get('/admin')
            ->assertOk()
            ->assertSee('Dashboard Kamar Tamu')
            ->assertSee(route('filament.admin.pages.dashboard-kamar-tamu'), false);
    }

    public function test_menu_navigasi_hanya_tampil_untuk_pengguna_yang_berhak_mengelola_kamar(): void
    {
        $petugasKamar = User::create([
            'name' => 'Petugas Kamar',
            'email' => 'petugas-kamar@test.local',
            'password' => 'password',
            'role' => 'petugas',
            'menu_permissions' => ['KamarResource'],
        ]);

        $this->actingAs($petugasKamar);
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        $this->assertTrue(DashboardKamarTamu::canAccess());
        $this->get('/admin')
            ->assertOk()
            ->assertSee('Dashboard Kamar Tamu')
            ->assertSee(route('filament.admin.pages.dashboard-kamar-tamu'), false);
    }

    public function test_menu_navigasi_tidak_tampil_untuk_pengguna_tanpa_izin_kelola_kamar(): void
    {
        $petugasLain = User::create([
            'name' => 'Petugas Lain',
            'email' => 'petugas-lain@test.local',
            'password' => 'password',
            'role' => 'petugas',
            'menu_permissions' => ['ScanPresensiKegiatan'],
        ]);

        $this->actingAs($petugasLain);
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        $this->assertFalse(DashboardKamarTamu::canAccess());
        $this->get('/admin')
            ->assertOk()
            ->assertDontSee('Dashboard Kamar Tamu');
        $this->get('/admin/dashboard-kamar-tamu')->assertForbidden();
    }
}
