<?php

namespace Tests\Feature;

use App\Filament\Resources\TamuRombongans\Pages\CreateTamuRombongan;
use App\Filament\Resources\TamuRombongans\Pages\EditTamuRombongan;
use App\Filament\Resources\TamuRombongans\Pages\ListTamuRombongans;
use App\Filament\Resources\TamuRombongans\Pages\ViewTamuRombongan;
use App\Filament\Resources\TamuRombongans\TamuRombonganResource;
use App\Filament\Resources\Tamus\Pages\CreateTamu;
use App\Filament\Resources\Tamus\Pages\EditTamu;
use App\Filament\Resources\Tamus\Pages\ListTamus;
use App\Filament\Resources\Tamus\Pages\ViewTamu;
use App\Filament\Resources\Tamus\TamuResource;
use App\Models\KategoriTamu;
use App\Models\Qrcode;
use App\Models\Tamu;
use App\Models\TamuRombongan;
use App\Models\User;
use App\Support\TamuPenerimaan;
use Filament\Facades\Filament;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use RuntimeException;
use Tests\TestCase;

class PenerimaanTamuTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->createTables();

        $user = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@test.local',
            'password' => 'password',
            'role' => 'admin',
        ]);

        $this->actingAs($user);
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
            $table->timestamps();
        });

        Schema::create('kategori_tamus', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->timestamps();
        });

        Schema::create('kamars', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kamar')->nullable();
            $table->unsignedBigInteger('tipe_kamar_id')->nullable();
            $table->unsignedBigInteger('status_kamar_id')->nullable();
            $table->unsignedBigInteger('kategori_tamu_id')->nullable();
            $table->string('keterangan')->nullable();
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
    }

    protected function fotoDataUrl(): string
    {
        return 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/p9sAAAAASUVORK5CYII=';
    }

    protected function fotoDataUrlDariGd(string $format): string
    {
        $image = imagecreatetruecolor(4, 4);
        ob_start();

        match ($format) {
            'jpg' => imagejpeg($image),
            'webp' => imagewebp($image),
            default => imagepng($image),
        };

        $binary = ob_get_clean();
        imagedestroy($image);

        $mime = match ($format) {
            'jpg' => 'jpeg',
            'webp' => 'webp',
            default => 'png',
        };

        return "data:image/{$mime};base64,".base64_encode($binary);
    }

    public function test_halaman_penerimaan_tamu_dapat_dirender_dan_memiliki_field_gabungan(): void
    {
        Livewire::test(ListTamuRombongans::class)->assertSuccessful();
        Livewire::test(ListTamus::class)->assertSuccessful();

        Livewire::test(CreateTamuRombongan::class)
            ->assertSuccessful()
            ->assertFormFieldExists('jenis_penerimaan')
            ->assertFormFieldExists('nama_rombongan')
            ->assertFormFieldExists('ketua_rombongan')
            ->assertFormFieldExists('nomor_hp_ketua')
            ->assertFormFieldExists('jumlah_tamu')
            ->assertFormFieldExists('nama_tamu')
            ->assertFormFieldExists('nomor_hp')
            ->assertFormFieldExists('kategori_tamu_id')
            ->assertFormFieldExists('jenis_kelamin')
            ->assertFormFieldExists('tanggal_kunjungan')
            ->assertFormFieldExists('jam_masuk')
            ->assertFormFieldExists('jam_keluar')
            ->assertFormFieldExists('keperluan')
            ->assertFormFieldExists('bertemu_dengan')
            ->assertFormFieldExists('jenis_identitas')
            ->assertFormFieldExists('nomor_identitas')
            ->assertFormFieldExists('kamar_id')
            ->assertFormFieldExists('status_menginap')
            ->assertFormFieldExists('status_kunjungan')
            ->assertFormFieldExists('catatan')
            ->assertFormFieldExists('foto')
            ->assertFormFieldExists('qrcode');
    }

    public function test_buat_penerimaan_tamu_pribadi_dan_simpan_foto(): void
    {
        Storage::fake('public');

        Livewire::test(CreateTamuRombongan::class)
            ->fillForm([
                'jenis_penerimaan' => 'pribadi',
                'nama_tamu' => 'Budi Santoso',
                'nomor_hp' => '08123456789',
                'asal' => 'Bandung',
                'jenis_kelamin' => 'Laki-laki',
                'tanggal_kunjungan' => '2026-12-24',
                'jam_masuk' => '08:30',
                'keperluan' => 'Silaturahmi',
                'bertemu_dengan' => 'Pengasuh',
                'jenis_identitas' => 'KTP',
                'nomor_identitas' => '3273010101010001',
                'status_menginap' => false,
                'status_kunjungan' => 'Masuk',
                'catatan' => 'Catatan tamu',
                'foto' => $this->fotoDataUrl(),
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $tamu = Tamu::first();

        $this->assertNotNull($tamu);
        $this->assertSame('Budi Santoso', $tamu->nama_tamu);
        $this->assertSame('Masuk', $tamu->status_kunjungan);
        $this->assertSame(0, TamuRombongan::count());
        $this->assertNotNull($tamu->foto);
        $this->assertTrue(Storage::disk('public')->exists($tamu->foto));
    }

    public function test_buat_penerimaan_tamu_rombongan_tetap_tersimpan_ke_tabel_rombongan(): void
    {
        Storage::fake('public');

        Livewire::test(CreateTamuRombongan::class)
            ->fillForm([
                'jenis_penerimaan' => 'rombongan',
                'nama_rombongan' => 'Rombongan Majelis',
                'ketua_rombongan' => 'Ahmad',
                'nomor_hp_ketua' => '0811111111',
                'asal' => 'Surabaya',
                'jumlah_laki_dewasa' => 10,
                'jumlah_wanita_dewasa' => 5,
                'jumlah_anak_anak' => 2,
                'status_menginap' => false,
                'status_kunjungan' => 'Masuk',
                'jumlah_bus' => 1,
                'jumlah_mobil' => 2,
                'nomor_polisi' => 'B 1234 CD',
                'catatan' => 'Rombongan lengkap',
                'foto' => $this->fotoDataUrl(),
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $rombongan = TamuRombongan::first();

        $this->assertNotNull($rombongan);
        $this->assertSame('Rombongan Majelis', $rombongan->nama_rombongan);
        $this->assertSame('Ahmad', $rombongan->ketua_rombongan);
        $this->assertSame(0, Tamu::count());
        $this->assertNotNull($rombongan->foto);
        $this->assertTrue(Storage::disk('public')->exists($rombongan->foto));
    }

    public function test_tambah_anggota_rombongan_via_pilihan_qrcode_tetap_berfungsi(): void
    {
        Qrcode::create([
            'code' => 'QR-001',
            'status' => 'aktif',
        ]);

        Livewire::test(CreateTamuRombongan::class)
            ->fillForm([
                'jenis_penerimaan' => 'rombongan',
                'nama_rombongan' => 'Rombongan QR',
                'ketua_rombongan' => 'Hasan',
                'status_kunjungan' => 'Masuk',
            ])
            ->set('data.pilih_qrcode', 'QR-001')
            ->assertSet('data.kode_qrcodes', ['QR-001'])
            ->call('create')
            ->assertHasNoFormErrors();

        $rombongan = TamuRombongan::first();

        $this->assertNotNull($rombongan);
        $this->assertSame(['QR-001'], $rombongan->kode_qrcodes);
        $this->assertSame(1, $rombongan->jumlah_tamu);
    }

    public function test_validasi_field_wajib_mengikuti_jenis_penerimaan(): void
    {
        Livewire::test(CreateTamuRombongan::class)
            ->fillForm([
                'jenis_penerimaan' => 'pribadi',
                'nama_tamu' => '',
                'status_kunjungan' => 'Menunggu',
            ])
            ->call('create')
            ->assertHasFormErrors(['nama_tamu' => 'required'])
            ->assertHasNoFormErrors(['nama_rombongan', 'ketua_rombongan']);

        Livewire::test(CreateTamuRombongan::class)
            ->fillForm([
                'jenis_penerimaan' => 'rombongan',
                'nama_rombongan' => '',
                'ketua_rombongan' => '',
                'status_kunjungan' => 'Menunggu',
            ])
            ->call('create')
            ->assertHasFormErrors(['nama_rombongan' => 'required', 'ketua_rombongan' => 'required'])
            ->assertHasNoFormErrors(['nama_tamu']);
    }

    public function test_edit_data_tamu_lama_dan_tipe_kunjungan_lama_tetap_bisa(): void
    {
        Storage::fake('public');

        $tamu = Tamu::create([
            'nama_tamu' => 'Tamu Lama',
            'asal' => 'Jakarta',
            'status_kunjungan' => 'Menginap',
            'status_menginap' => true,
        ]);

        Livewire::test(EditTamu::class, ['record' => $tamu->getRouteKey()])
            ->fillForm([
                'nama_tamu' => 'Tamu Lama Diperbarui',
                'status_kunjungan' => 'Menginap',
                'status_menginap' => true,
                'foto' => $this->fotoDataUrl(),
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $tamu->refresh();

        $this->assertSame('Tamu Lama Diperbarui', $tamu->nama_tamu);
        $this->assertSame('Menginap', $tamu->status_kunjungan);
        $this->assertNotNull($tamu->foto);
        $this->assertTrue(Storage::disk('public')->exists($tamu->foto));
    }

    public function test_edit_data_rombongan_lama_tetap_bisa(): void
    {
        $rombongan = TamuRombongan::create([
            'nama_rombongan' => 'Rombongan Lama',
            'ketua_rombongan' => 'Umar',
            'asal' => 'Malang',
            'jumlah_tamu' => 3,
            'status_kunjungan' => 'Selesai',
        ]);

        Livewire::test(EditTamuRombongan::class, ['record' => $rombongan->getRouteKey()])
            ->fillForm([
                'nama_rombongan' => 'Rombongan Lama Diperbarui',
                'ketua_rombongan' => 'Umar',
                'asal' => 'Malang',
                'status_kunjungan' => 'Selesai',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $rombongan->refresh();

        $this->assertSame('Rombongan Lama Diperbarui', $rombongan->nama_rombongan);
        $this->assertSame('Selesai', $rombongan->status_kunjungan);
        $this->assertSame(3, $rombongan->jumlah_tamu);
    }

    public function test_detail_tamu_dan_rombongan_dapat_dilihat(): void
    {
        $tamu = Tamu::create([
            'nama_tamu' => 'Tamu Detail',
            'status_kunjungan' => 'Masuk',
        ]);

        $rombongan = TamuRombongan::create([
            'nama_rombongan' => 'Rombongan Detail',
            'ketua_rombongan' => 'Ali',
            'kode_qrcodes' => [],
        ]);

        Livewire::test(ViewTamu::class, ['record' => $tamu->getRouteKey()])->assertSuccessful();
        Livewire::test(ViewTamuRombongan::class, ['record' => $rombongan->getRouteKey()])->assertSuccessful();
    }

    public function test_penerimaan_pribadi_dengan_qrcode_tersedia_tetap_berfungsi(): void
    {
        Qrcode::create([
            'code' => 'QR-TAMU-01',
            'status' => 'aktif',
        ]);

        Livewire::test(CreateTamuRombongan::class)
            ->fillForm([
                'jenis_penerimaan' => 'pribadi',
                'nama_tamu' => 'Siti',
                'qrcode' => 'QR-TAMU-01',
                'status_kunjungan' => 'Menunggu',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $tamu = Tamu::first();

        $this->assertNotNull($tamu);
        $this->assertSame('QR-TAMU-01', $tamu->qrcode);
        $this->assertDatabaseHas('qrcodes', [
            'code' => 'QR-TAMU-01',
            'tamu_id' => $tamu->id,
        ]);
    }

    public function test_header_halaman_utama_menampilkan_dua_cta(): void
    {
        Livewire::test(ListTamuRombongans::class)
            ->assertSee('Tambah Penerimaan Tamu')
            ->assertSee('Data Kunjungan Tamu')
            ->assertSee(TamuRombonganResource::getUrl('create'), false)
            ->assertSee(TamuResource::getUrl('index'), false);
    }

    public function test_preview_dan_filter_data_kunjungan_tamu(): void
    {
        $kategori = KategoriTamu::create(['nama' => 'Umum']);

        $andi = Tamu::create([
            'nama_tamu' => 'Andi Pribadi',
            'asal' => 'Instansi Alpha',
            'kategori_tamu_id' => $kategori->id,
            'tanggal_kunjungan' => '2026-12-20',
            'status_kunjungan' => 'Masuk',
        ]);

        $budi = Tamu::create([
            'nama_tamu' => 'Budi Beta',
            'asal' => 'Instansi Beta',
            'tanggal_kunjungan' => '2026-12-21',
            'status_kunjungan' => 'Masuk',
        ]);

        $rombonganAlpha = TamuRombongan::create([
            'nama_rombongan' => 'Rombongan Alpha',
            'ketua_rombongan' => 'Ketua Alpha',
            'asal' => 'Instansi Alpha',
            'jumlah_tamu' => 5,
            'tanggal_checkin' => '2026-12-20',
            'status_kunjungan' => 'Masuk',
            'kode_qrcodes' => ['QR-ALPHA'],
        ]);

        $rombonganBeta = TamuRombongan::create([
            'nama_rombongan' => 'Rombongan Beta',
            'ketua_rombongan' => 'Ketua Beta',
            'asal' => 'Instansi Beta',
            'jumlah_tamu' => 3,
            'tanggal_checkin' => '2026-12-22',
            'status_kunjungan' => 'Menunggu',
            'kode_qrcodes' => [],
        ]);

        Livewire::test(ListTamuRombongans::class)
            ->assertSuccessful()
            ->assertSee('Semua Data')
            ->assertSee('Tamu Bukan Rombongan')
            ->assertSee('Tamu Rombongan')
            ->assertSee('Andi Pribadi')
            ->assertSee('Budi Beta')
            ->assertSee('Rombongan Alpha')
            ->assertSee('Rombongan Beta')
            ->assertSee('QR-ALPHA')
            ->assertSee('Instansi Alpha')
            ->set('urutanFilter', 'nama_asc')
            ->assertSeeInOrder(['Andi Pribadi', 'Budi Beta', 'Rombongan Alpha', 'Rombongan Beta'])
            ->call('setJenisFilter', 'pribadi')
            ->assertSee('Andi Pribadi')
            ->assertSee('Budi Beta')
            ->assertDontSee('Rombongan Alpha')
            ->assertDontSee('Rombongan Beta')
            ->call('setJenisFilter', 'rombongan')
            ->assertSee('Rombongan Alpha')
            ->assertSee('Rombongan Beta')
            ->assertDontSee('Andi Pribadi')
            ->assertDontSee('Budi Beta')
            ->call('setJenisFilter', 'semua')
            ->set('instansiFilter', 'Instansi Alpha')
            ->assertSee('Andi Pribadi')
            ->assertSee('Rombongan Alpha')
            ->assertDontSee('Budi Beta')
            ->assertDontSee('Rombongan Beta')
            ->call('resetFilters')
            ->set('searchFilter', 'Budi')
            ->assertSee('Budi Beta')
            ->assertDontSee('Andi Pribadi')
            ->assertDontSee('Rombongan Alpha')
            ->call('resetFilters')
            ->set('tanggalFilter', '2026-12-20')
            ->assertSee('Andi Pribadi')
            ->assertSee('Rombongan Alpha')
            ->assertDontSee('Budi Beta')
            ->assertDontSee('Rombongan Beta')
            ->call('resetFilters')
            ->call('setJenisFilter', 'pribadi')
            ->set('instansiFilter', 'Instansi Alpha')
            ->assertSee('Andi Pribadi')
            ->assertDontSee('Rombongan Alpha')
            ->assertDontSee('Budi Beta')
            ->call('resetFilters')
            ->assertSee('Andi Pribadi')
            ->assertSee('Rombongan Beta');

        Livewire::test(ListTamuRombongans::class)
            ->call('hapusKunjungan', 'rombongan', $rombonganBeta->id)
            ->assertHasNoErrors();

        $this->assertDatabaseMissing('tamu_rombongans', ['id' => $rombonganBeta->id]);
        $this->assertDatabaseHas('tamus', ['id' => $andi->id]);
        $this->assertDatabaseHas('tamus', ['id' => $budi->id]);
        $this->assertDatabaseHas('tamu_rombongans', ['id' => $rombonganAlpha->id]);
    }

    public function test_halaman_tamus_tidak_lagi_menjadi_form_penerimaan_terpisah(): void
    {
        Livewire::test(CreateTamu::class)
            ->assertRedirect();
    }

    public function test_komponen_webcam_memakai_get_user_media_video_saja(): void
    {
        $html = view('tamu-webcam', [
            'get' => fn ($key) => null,
            'operation' => 'create',
            'record' => null,
        ])->render();

        $this->assertStringContainsString(
            'navigator.mediaDevices.getUserMedia({ video: true, audio: false })',
            $html,
        );
        $this->assertStringContainsString('toDataURL', $html);
        $this->assertStringContainsString('canvas', $html);
        $this->assertStringContainsString('stopCamera', $html);
        $this->assertStringContainsString('pagehide', $html);
        $this->assertStringContainsString('Izin kamera ditolak', $html);
        $this->assertStringContainsString('this.destroyed', $html);
        $this->assertStringContainsString('Aktifkan Kamera', $html);
        $this->assertStringContainsString('Ambil Foto', $html);
        $this->assertStringContainsString('Ambil Ulang Foto', $html);
        $this->assertStringContainsString('Hapus Foto', $html);
        $this->assertStringContainsString('track.stop()', $html);
        $this->assertStringContainsString('waitForVideoReady', $html);
        $this->assertStringContainsString('startCamera($refs.video, $wire)', $html);
        $this->assertStringContainsString('capturePhoto($refs.video, $refs.canvas, $wire)', $html);
    }

    public function test_foto_tampil_di_tabel_dan_detail_serta_placeholder_saat_kosong(): void
    {
        Storage::fake('public');

        $fotoTamu = TamuPenerimaan::siapkanFoto($this->fotoDataUrl());
        $tamu = Tamu::create([
            'nama_tamu' => 'Tamu Bergambar',
            'status_kunjungan' => 'Masuk',
            'foto' => $fotoTamu,
        ]);

        $fotoRombongan = TamuPenerimaan::siapkanFoto($this->fotoDataUrl());
        $rombongan = TamuRombongan::create([
            'nama_rombongan' => 'Rombongan Bergambar',
            'ketua_rombongan' => 'Ketua',
            'status_kunjungan' => 'Masuk',
            'foto' => $fotoRombongan,
        ]);

        Livewire::test(ListTamus::class)->assertSee($fotoTamu);
        Livewire::test(ViewTamu::class, ['record' => $tamu->getRouteKey()])->assertSee($fotoTamu);

        Livewire::test(ListTamuRombongans::class)->assertSee($fotoRombongan);
        Livewire::test(ViewTamuRombongan::class, ['record' => $rombongan->getRouteKey()])->assertSee($fotoRombongan);

        $tanpaFoto = Tamu::create([
            'nama_tamu' => 'Tamu Tanpa Foto',
            'status_kunjungan' => 'Masuk',
        ]);

        Livewire::test(ViewTamu::class, ['record' => $tanpaFoto->getRouteKey()])
            ->assertSee('Belum ada foto pengunjung');
    }

    public function test_foto_disimpan_relatif_dengan_nama_uuid_dan_url_storage_valid(): void
    {
        Storage::fake('public');

        $path = TamuPenerimaan::siapkanFoto($this->fotoDataUrl());

        $this->assertNotNull($path);
        $this->assertMatchesRegularExpression(
            '#^tamu/foto/[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}\.png$#',
            $path,
        );
        $this->assertStringNotContainsString('data:image', $path);
        $this->assertTrue(Storage::disk('public')->exists($path));
        $this->assertStringContainsString('storage/tamu/foto/', Storage::disk('public')->url($path));
    }

    public function test_validasi_format_dan_ukuran_foto(): void
    {
        Storage::fake('public');

        $gifDataUrl = 'data:image/gif;base64,'.base64_encode(
            base64_decode('R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw==')
        );

        try {
            TamuPenerimaan::siapkanFoto($gifDataUrl);
            $this->fail('GIF seharusnya ditolak.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('data.foto', $exception->errors());
        }

        $palsu = 'data:image/png;base64,'.base64_encode('bukan gambar');
        try {
            TamuPenerimaan::siapkanFoto($palsu);
            $this->fail('Biner bukan gambar seharusnya ditolak.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('data.foto', $exception->errors());
        }

        $terlaluBesar = 'data:image/png;base64,'.base64_encode(str_repeat('a', TamuPenerimaan::FOTO_MAX_BYTES + 1));
        try {
            TamuPenerimaan::siapkanFoto($terlaluBesar);
            $this->fail('Foto lebih dari 5 MB seharusnya ditolak.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('data.foto', $exception->errors());
        }

        try {
            TamuPenerimaan::siapkanFoto('../../.env', null);
            $this->fail('Path di luar folder foto seharusnya ditolak.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('data.foto', $exception->errors());
        }

        $this->assertSame([], Storage::disk('public')->files('tamu/foto'));
    }

    public function test_format_jpg_png_webp_diterima_dengan_ekstensi_sesuai(): void
    {
        Storage::fake('public');

        foreach (['jpg', 'png', 'webp'] as $format) {
            $path = TamuPenerimaan::siapkanFoto($this->fotoDataUrlDariGd($format));

            $this->assertStringEndsWith('.'.$format, $path);
            $this->assertTrue(Storage::disk('public')->exists($path));
        }

        $this->assertCount(3, Storage::disk('public')->files('tamu/foto'));
    }

    public function test_record_tanpa_foto_tidak_membuat_file(): void
    {
        Storage::fake('public');

        Livewire::test(CreateTamuRombongan::class)
            ->fillForm([
                'jenis_penerimaan' => 'pribadi',
                'nama_tamu' => 'Tanpa Foto Pribadi',
                'status_kunjungan' => 'Menunggu',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        Livewire::test(CreateTamuRombongan::class)
            ->fillForm([
                'jenis_penerimaan' => 'rombongan',
                'nama_rombongan' => 'Tanpa Foto Rombongan',
                'ketua_rombongan' => 'Ketua',
                'status_kunjungan' => 'Menunggu',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertNull(Tamu::firstOrFail()->foto);
        $this->assertNull(TamuRombongan::firstOrFail()->foto);
        $this->assertSame([], Storage::disk('public')->files('tamu/foto'));
    }

    public function test_kegagalan_hapus_database_tidak_menghapus_file_foto(): void
    {
        Storage::fake('public');

        $fotoTamu = TamuPenerimaan::siapkanFoto($this->fotoDataUrl());
        $tamu = Tamu::create([
            'nama_tamu' => 'Rollback Hapus',
            'status_kunjungan' => 'Menunggu',
            'foto' => $fotoTamu,
        ]);

        $fotoRombongan = TamuPenerimaan::siapkanFoto($this->fotoDataUrl());
        $rombongan = TamuRombongan::create([
            'nama_rombongan' => 'Rollback Hapus Rombongan',
            'ketua_rombongan' => 'Ketua',
            'status_kunjungan' => 'Menunggu',
            'foto' => $fotoRombongan,
        ]);

        try {
            DB::transaction(function () use ($tamu, $rombongan): void {
                $tamu->delete();
                $rombongan->delete();

                throw new RuntimeException('rollback delete');
            });
            $this->fail('Transaksi hapus seharusnya di-rollback.');
        } catch (RuntimeException $exception) {
            $this->assertSame('rollback delete', $exception->getMessage());
        }

        $this->assertDatabaseHas('tamus', ['id' => $tamu->id]);
        $this->assertDatabaseHas('tamu_rombongans', ['id' => $rombongan->id]);
        $this->assertTrue(Storage::disk('public')->exists($fotoTamu));
        $this->assertTrue(Storage::disk('public')->exists($fotoRombongan));
    }

    public function test_ganti_foto_menghapus_foto_lama_dan_hapus_foto_menghapus_file_fisik(): void
    {
        Storage::fake('public');

        Livewire::test(CreateTamuRombongan::class)
            ->fillForm([
                'jenis_penerimaan' => 'pribadi',
                'nama_tamu' => 'Pengunjung Foto',
                'status_kunjungan' => 'Masuk',
                'foto' => $this->fotoDataUrl(),
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $tamu = Tamu::firstOrFail();
        $fotoPertama = $tamu->foto;

        $this->assertTrue(Storage::disk('public')->exists($fotoPertama));

        Livewire::test(EditTamu::class, ['record' => $tamu->getRouteKey()])
            ->fillForm([
                'nama_tamu' => 'Pengunjung Foto',
                'foto' => $this->fotoDataUrl(),
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $tamu->refresh();
        $fotoKedua = $tamu->foto;

        $this->assertNotSame($fotoPertama, $fotoKedua);
        $this->assertFalse(Storage::disk('public')->exists($fotoPertama));
        $this->assertTrue(Storage::disk('public')->exists($fotoKedua));

        Livewire::test(EditTamu::class, ['record' => $tamu->getRouteKey()])
            ->fillForm([
                'nama_tamu' => 'Pengunjung Foto',
                'foto' => null,
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $tamu->refresh();

        $this->assertNull($tamu->foto);
        $this->assertFalse(Storage::disk('public')->exists($fotoKedua));
        $this->assertSame([], Storage::disk('public')->files('tamu/foto'));
    }

    public function test_hapus_data_tamu_dan_rombongan_menghapus_file_foto(): void
    {
        Storage::fake('public');

        $fotoTamu = TamuPenerimaan::siapkanFoto($this->fotoDataUrl());
        $tamu = Tamu::create([
            'nama_tamu' => 'Akan Dihapus',
            'status_kunjungan' => 'Menunggu',
            'foto' => $fotoTamu,
        ]);

        $tamu->delete();

        $this->assertFalse(Storage::disk('public')->exists($fotoTamu));

        $fotoRombongan = TamuPenerimaan::siapkanFoto($this->fotoDataUrl());
        $rombongan = TamuRombongan::create([
            'nama_rombongan' => 'Rombongan Akan Dihapus',
            'ketua_rombongan' => 'Ketua',
            'status_kunjungan' => 'Menunggu',
            'foto' => $fotoRombongan,
        ]);

        $rombongan->delete();

        $this->assertFalse(Storage::disk('public')->exists($fotoRombongan));
        $this->assertSame([], Storage::disk('public')->files('tamu/foto'));
    }

    public function test_kegagalan_simpan_database_tidak_menghilangkan_foto_lama_dan_menghapus_foto_baru(): void
    {
        Storage::fake('public');

        $fotoLama = TamuPenerimaan::siapkanFoto($this->fotoDataUrl());
        $tamu = Tamu::create([
            'nama_tamu' => 'Tamu Stabil',
            'status_kunjungan' => 'Masuk',
            'foto' => $fotoLama,
        ]);

        Event::listen('eloquent.updating: App\Models\Tamu', function (): void {
            throw new RuntimeException('forced failure');
        });

        try {
            Livewire::test(EditTamu::class, ['record' => $tamu->getRouteKey()])
                ->fillForm([
                    'nama_tamu' => 'Tamu Berubah',
                    'foto' => $this->fotoDataUrl(),
                ])
                ->call('save');
            $this->fail('Penyimpanan seharusnya gagal.');
        } catch (RuntimeException $exception) {
            $this->assertSame('forced failure', $exception->getMessage());
        } finally {
            Event::forget('eloquent.updating: App\Models\Tamu');
        }

        $tamu->refresh();

        $this->assertSame('Tamu Stabil', $tamu->nama_tamu);
        $this->assertSame($fotoLama, $tamu->foto);
        $this->assertTrue(Storage::disk('public')->exists($fotoLama));
        $this->assertSame([$fotoLama], Storage::disk('public')->files('tamu/foto'));
    }

    public function test_form_menolak_foto_dengan_format_tidak_didukung(): void
    {
        Storage::fake('public');

        $gifDataUrl = 'data:image/gif;base64,'.base64_encode(
            base64_decode('R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw==')
        );

        Livewire::test(CreateTamuRombongan::class)
            ->fillForm([
                'jenis_penerimaan' => 'pribadi',
                'nama_tamu' => 'Foto GIF',
                'status_kunjungan' => 'Menunggu',
                'foto' => $gifDataUrl,
            ])
            ->call('create')
            ->assertHasFormErrors(['foto']);

        $this->assertSame(0, Tamu::count());
        $this->assertSame([], Storage::disk('public')->files('tamu/foto'));
    }

    public function test_kegagalan_update_saat_hapus_foto_tidak_menghapus_file_lama(): void
    {
        Storage::fake('public');

        $fotoLama = TamuPenerimaan::siapkanFoto($this->fotoDataUrl());
        $tamu = Tamu::create([
            'nama_tamu' => 'Tamu Hapus Foto Gagal',
            'status_kunjungan' => 'Masuk',
            'foto' => $fotoLama,
        ]);

        Event::listen('eloquent.updating: App\Models\Tamu', function (): void {
            throw new RuntimeException('forced remove failure');
        });

        try {
            Livewire::test(EditTamu::class, ['record' => $tamu->getRouteKey()])
                ->fillForm([
                    'nama_tamu' => 'Tamu Hapus Foto Gagal',
                    'foto' => null,
                ])
                ->call('save');
            $this->fail('Penyimpanan seharusnya gagal.');
        } catch (RuntimeException $exception) {
            $this->assertSame('forced remove failure', $exception->getMessage());
        } finally {
            Event::forget('eloquent.updating: App\Models\Tamu');
        }

        $tamu->refresh();

        $this->assertSame($fotoLama, $tamu->foto);
        $this->assertTrue(Storage::disk('public')->exists($fotoLama));
        $this->assertSame([$fotoLama], Storage::disk('public')->files('tamu/foto'));
    }

    public function test_kegagalan_create_database_tidak_meninggalkan_foto_yatim(): void
    {
        Storage::fake('public');

        Event::listen('eloquent.creating: App\Models\TamuRombongan', function (): void {
            throw new RuntimeException('forced create failure');
        });

        try {
            Livewire::test(CreateTamuRombongan::class)
                ->fillForm([
                    'jenis_penerimaan' => 'rombongan',
                    'nama_rombongan' => 'Rombongan Gagal',
                    'ketua_rombongan' => 'Ketua',
                    'status_kunjungan' => 'Menunggu',
                    'foto' => $this->fotoDataUrl(),
                ])
                ->call('create');
            $this->fail('Create seharusnya gagal.');
        } catch (RuntimeException $exception) {
            $this->assertSame('forced create failure', $exception->getMessage());
        } finally {
            Event::forget('eloquent.creating: App\Models\TamuRombongan');
        }

        $this->assertSame(0, TamuRombongan::count());
        $this->assertSame([], Storage::disk('public')->files('tamu/foto'));
    }
}
