<?php

namespace Tests\Feature;

use App\Filament\Pages\LaporanKamarTerisi;
use App\Models\Kamar;
use App\Models\KamarTransaksi;
use App\Models\KategoriTamu;
use App\Models\StatusKamar;
use App\Models\Tamu;
use App\Models\TamuRombongan;
use App\Models\TipeKamar;
use App\Models\User;
use App\Support\LaporanKamarTerisiService;
use Filament\Facades\Filament;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use OpenSpout\Reader\XLSX\Reader;
use Tests\TestCase;

class LaporanKamarTerisiTest extends TestCase
{
    protected User $admin;

    protected TipeKamar $tipeVip;

    protected TipeKamar $tipeAstra;

    protected KategoriTamu $kategoriUmum;

    protected KategoriTamu $kategoriVvip;

    protected StatusKamar $statusAdaTamu;

    protected StatusKamar $statusKosong;

    protected function setUp(): void
    {
        parent::setUp();

        $this->createTables();

        $this->admin = User::create([
            'name' => 'Admin Laporan',
            'email' => 'admin-laporan@test.local',
            'password' => 'password',
            'role' => 'admin',
        ]);

        $this->tipeVip = TipeKamar::create(['nama' => 'VIP']);
        $this->tipeAstra = TipeKamar::create(['nama' => 'ASTRA']);
        $this->kategoriUmum = KategoriTamu::create(['nama' => 'Umum']);
        $this->kategoriVvip = KategoriTamu::create(['nama' => 'VVIP']);
        $this->statusAdaTamu = StatusKamar::create(['nama' => 'Ada Tamu', 'warna' => '#f97316']);
        $this->statusKosong = StatusKamar::create(['nama' => 'Kosong', 'warna' => '#22c55e']);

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
            $table->unsignedBigInteger('tipe_kamar_id')->nullable();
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

    protected function buatKamar(string $nama, TipeKamar $tipe, KategoriTamu $kategori): Kamar
    {
        return Kamar::create([
            'nama_kamar' => $nama,
            'tipe_kamar_id' => $tipe->id,
            'status_kamar_id' => $this->statusAdaTamu->id,
            'kategori_tamu_id' => $kategori->id,
            'keterangan' => 'Kamar uji laporan',
        ]);
    }

    protected function buatTamu(string $nama, KategoriTamu $kategori): Tamu
    {
        return Tamu::create([
            'nama_tamu' => $nama,
            'nomor_hp' => '081234567890',
            'asal' => 'Instansi Uji',
            'kategori_tamu_id' => $kategori->id,
            'status_kunjungan' => 'Menginap',
        ]);
    }

    protected function buatTransaksi(array $attributes): KamarTransaksi
    {
        return KamarTransaksi::create(array_merge([
            'jenis_tamu' => 'pribadi',
            'nama_tamu' => '-',
            'jumlah_penghuni' => 1,
            'lama_menginap' => 1,
            'status' => KamarTransaksi::STATUS_AKTIF,
            'petugas_checkin_id' => $this->admin->id,
        ], $attributes));
    }

    protected function seedLaporan(): array
    {
        $kamarPrivate = $this->buatKamar('KAMAR A-101', $this->tipeVip, $this->kategoriUmum);
        $kamarRombongan = $this->buatKamar('KAMAR B-202', $this->tipeAstra, $this->kategoriVvip);
        $kamarCheckout = $this->buatKamar('KAMAR C-303', $this->tipeVip, $this->kategoriUmum);

        $tamuPrivate = $this->buatTamu('Andi Pratama', $this->kategoriUmum);
        $tamuCheckout = $this->buatTamu('Sudah Checkout', $this->kategoriUmum);

        $rombongan = TamuRombongan::create([
            'nama_rombongan' => 'Rombongan Al-Fatih',
            'ketua_rombongan' => 'Ustadz Hasan',
            'asal' => 'Bandung',
            'jumlah_tamu' => 8,
            'status_kunjungan' => 'Masuk',
        ]);

        $privateTransaction = $this->buatTransaksi([
            'kamar_id' => $kamarPrivate->id,
            'nama_kamar' => $kamarPrivate->nama_kamar,
            'jenis_tamu' => 'pribadi',
            'tamu_id' => $tamuPrivate->id,
            'nama_tamu' => $tamuPrivate->nama_tamu,
            'kategori_tamu_id' => $this->kategoriUmum->id,
            'tipe_kamar_id' => $this->tipeVip->id,
            'tanggal_checkin' => '2026-12-20',
            'tanggal_rencana_checkout' => '2026-12-23',
            'lama_menginap' => 3,
            'jumlah_penghuni' => 2,
            'keterangan' => 'Kunjungan keluarga',
        ]);

        $rombonganTransaction = $this->buatTransaksi([
            'kamar_id' => $kamarRombongan->id,
            'nama_kamar' => $kamarRombongan->nama_kamar,
            'jenis_tamu' => 'rombongan',
            'tamu_id' => null,
            'tamu_rombongan_id' => $rombongan->id,
            'nama_tamu' => 'Snapshot Rombongan',
            'kategori_tamu_id' => $this->kategoriVvip->id,
            'tipe_kamar_id' => $this->tipeAstra->id,
            'tanggal_checkin' => '2026-12-22',
            'tanggal_rencana_checkout' => '2026-12-25',
            'lama_menginap' => 3,
            'jumlah_penghuni' => 5,
            'keterangan' => 'Kunjungan resmi',
        ]);

        $checkoutTransaction = $this->buatTransaksi([
            'kamar_id' => $kamarCheckout->id,
            'nama_kamar' => $kamarCheckout->nama_kamar,
            'jenis_tamu' => 'pribadi',
            'tamu_id' => $tamuCheckout->id,
            'nama_tamu' => $tamuCheckout->nama_tamu,
            'kategori_tamu_id' => $this->kategoriUmum->id,
            'tipe_kamar_id' => $this->tipeVip->id,
            'tanggal_checkin' => '2026-12-18',
            'tanggal_rencana_checkout' => '2026-12-19',
            'tanggal_checkout' => '2026-12-19',
            'lama_menginap' => 1,
            'jumlah_penghuni' => 1,
            'status' => KamarTransaksi::STATUS_CHECKOUT,
            'checked_out_at' => now(),
        ]);

        return compact('kamarPrivate', 'kamarRombongan', 'kamarCheckout', 'tamuPrivate', 'rombongan', 'privateTransaction', 'rombonganTransaction', 'checkoutTransaction');
    }

    public function test_halaman_laporan_dirender_dengan_menu_dan_kolom_lengkap(): void
    {
        $this->seedLaporan();

        $data = LaporanKamarTerisiService::getReport();

        $this->assertSame(2, $data['summary']['totalKamarTerisi']);
        $this->assertSame(10, $data['summary']['totalPenghuni']);
        $this->assertCount(2, $data['rows']);
        $this->assertSame('Andi Pratama', $data['rows'][0]['nama_tamu']);
        $this->assertSame(2, $data['rows'][0]['jumlah_penghuni']);
        $this->assertSame('Rombongan Al-Fatih', $data['rows'][1]['nama_tamu']);
        $this->assertSame(8, $data['rows'][1]['jumlah_penghuni']);
        $this->assertSame('Kunjungan keluarga', $data['rows'][0]['keterangan']);
        $this->assertSame('Admin Laporan', $data['rows'][0]['petugas_checkin']);
        $this->assertSame('20-12-2026', $data['rows'][0]['tanggal_checkin']);
        $this->assertSame('23-12-2026', $data['rows'][0]['tanggal_rencana_checkout']);
        $this->assertSame(3, $data['rows'][0]['lama_menginap']);

        $this->assertSame('Laporan Kamar Terisi Tamu', LaporanKamarTerisi::getNavigationLabel());
        $this->assertSame('PENGUNJUNG', LaporanKamarTerisi::getNavigationGroup());
        $this->assertContains(LaporanKamarTerisi::class, Filament::getPanel('admin')->getPages());

        $this->get('/admin')
            ->assertOk()
            ->assertSee('Laporan Kamar Terisi Tamu')
            ->assertSee(route('filament.admin.pages.laporan-kamar-terisi'), false);

        $this->get('/admin/laporan-kamar-terisi')
            ->assertOk()
            ->assertSee('Laporan Kamar Terisi Tamu')
            ->assertSee('Total Kamar Terisi')
            ->assertSee('Total Jumlah Penghuni')
            ->assertSee('Ringkasan Berdasarkan Kategori Tamu')
            ->assertSee('Nomor/Nama Kamar')
            ->assertSee('Jenis Kamar')
            ->assertSee('Tipe Kamar')
            ->assertSee('Nama Tamu')
            ->assertSee('Kategori Tamu')
            ->assertSee('Jumlah Penghuni')
            ->assertSee('Tanggal Check-In')
            ->assertSee('Rencana Check-Out')
            ->assertSee('Lama Menginap')
            ->assertSee('Petugas Check-In')
            ->assertSee('Keterangan')
            ->assertSee('Andi Pratama')
            ->assertSee('Rombongan Al-Fatih')
            ->assertDontSee('Sudah Checkout');
    }

    public function test_filter_dan_pencarian_memengaruhi_tabel_dan_ringkasan(): void
    {
        $this->seedLaporan();

        $byDate = LaporanKamarTerisiService::getReport([
            'tanggal_checkin_dari' => '2026-12-22',
            'tanggal_checkin_sampai' => '2026-12-22',
        ]);
        $this->assertSame(1, $byDate['summary']['totalKamarTerisi']);
        $this->assertSame('Rombongan Al-Fatih', $byDate['rows'][0]['nama_tamu']);
        $this->assertSame(8, $byDate['summary']['totalPenghuni']);

        $byKategori = LaporanKamarTerisiService::getReport(['kategori_tamu_id' => $this->kategoriVvip->id]);
        $this->assertSame(1, $byKategori['summary']['totalKamarTerisi']);
        $this->assertSame('Rombongan Al-Fatih', $byKategori['rows'][0]['nama_tamu']);
        $this->assertSame(1, $byKategori['summary']['kategori']->count());
        $this->assertSame('VVIP', $byKategori['summary']['kategori'][0]['nama']);
        $this->assertSame(8, $byKategori['summary']['kategori'][0]['jumlah_penghuni']);

        $byJenisKamar = LaporanKamarTerisiService::getReport(['jenis_kamar_id' => $this->seedKamarId('KAMAR A-101')]);
        $this->assertSame(1, $byJenisKamar['summary']['totalKamarTerisi']);
        $this->assertSame('Andi Pratama', $byJenisKamar['rows'][0]['nama_tamu']);

        $byTipe = LaporanKamarTerisiService::getReport(['tipe_kamar_id' => $this->tipeAstra->id]);
        $this->assertSame(1, $byTipe['summary']['totalKamarTerisi']);
        $this->assertSame('Rombongan Al-Fatih', $byTipe['rows'][0]['nama_tamu']);

        $byNamaTamu = LaporanKamarTerisiService::getReport(['search' => 'Andi']);
        $this->assertSame(1, $byNamaTamu['summary']['totalKamarTerisi']);
        $this->assertSame('Andi Pratama', $byNamaTamu['rows'][0]['nama_tamu']);

        $byNomorKamar = LaporanKamarTerisiService::getReport(['search' => 'B-202']);
        $this->assertSame(1, $byNomorKamar['summary']['totalKamarTerisi']);
        $this->assertSame('Rombongan Al-Fatih', $byNomorKamar['rows'][0]['nama_tamu']);

        $byRombongan = LaporanKamarTerisiService::getReport(['search' => 'Al-Fatih']);
        $this->assertSame(1, $byRombongan['summary']['totalKamarTerisi']);
        $this->assertSame('Rombongan Al-Fatih', $byRombongan['rows'][0]['nama_tamu']);

        $this->get('/admin/laporan-kamar-terisi?search=Andi')
            ->assertOk()
            ->assertSee('Andi Pratama')
            ->assertDontSee('Rombongan Al-Fatih');

        $this->get('/admin/laporan-kamar-terisi?kategori_tamu_id='.$this->kategoriVvip->id)
            ->assertOk()
            ->assertSee('Rombongan Al-Fatih')
            ->assertDontSee('Andi Pratama');
    }

    protected function seedKamarId(string $nama): int
    {
        return Kamar::where('nama_kamar', $nama)->value('id');
    }

    public function test_cetak_a4_landscape_dan_print_mode(): void
    {
        $this->seedLaporan();

        $this->get('/admin/laporan-kamar-terisi?print=1&kategori_tamu_id='.$this->kategoriVvip->id)
            ->assertOk()
            ->assertSee('size: A4 landscape', false)
            ->assertSee('@media print', false)
            ->assertSee('window.print()', false)
            ->assertSee('Laporan Kamar Terisi Tamu')
            ->assertSee('Tanggal Cetak:')
            ->assertSee('Rombongan Al-Fatih')
            ->assertDontSee('Andi Pratama');

        $data = app(LaporanKamarTerisi::class)->getData(Request::create('/admin/laporan-kamar-terisi', 'GET', [
            'kategori_tamu_id' => $this->kategoriVvip->id,
            'print' => 1,
        ]));
        $this->assertTrue($data['printMode']);
        $this->assertStringContainsString('print=1', $data['printUrl']);
        $this->assertStringContainsString('kategori_tamu_id='.$this->kategoriVvip->id, $data['excelUrl']);
    }

    public function test_export_excel_valid_xlsx_dan_mengikuti_filter(): void
    {
        $this->seedLaporan();

        $report = LaporanKamarTerisiService::getReport(['kategori_tamu_id' => $this->kategoriVvip->id]);
        $path = tempnam(sys_get_temp_dir(), 'laporan-test-').'.xlsx';
        LaporanKamarTerisiService::exportXlsx($report, $path);

        $this->assertFileExists($path);
        $this->assertSame('PK', substr(file_get_contents($path), 0, 2));

        $zip = new \ZipArchive;
        $this->assertTrue($zip->open($path) === true);
        $this->assertNotFalse($zip->locateName('[Content_Types].xml'));
        $this->assertNotFalse($zip->locateName('xl/workbook.xml'));
        $this->assertNotFalse($zip->locateName('xl/worksheets/sheet1.xml'));
        $stylesXml = $zip->getFromName('xl/styles.xml');
        $this->assertIsString($stylesXml);
        $this->assertStringContainsString('<b/>', $stylesXml);
        $zip->close();

        $reader = new Reader;
        $reader->open($path);
        $rows = [];
        $widths = [];
        $sheetName = '';

        foreach ($reader->getSheetIterator() as $sheet) {
            $sheetName = $sheet->getName();
            $widths = $sheet->getColumnWidths();

            foreach ($sheet->getRowIterator() as $row) {
                $rows[] = array_map(fn ($cell) => $cell->getValue(), $row->getCells());
            }

            break;
        }

        $reader->close();
        @unlink($path);

        $this->assertNotSame('', $sheetName);
        $this->assertNotEmpty($widths);
        $this->assertGreaterThanOrEqual(12, count($widths));
        $this->assertSame('LAPORAN KAMAR TERISI TAMU', $rows[0][0]);
        $this->assertStringContainsString('Tanggal Cetak:', (string) $rows[1][0]);
        $this->assertStringContainsString('Total Kamar Terisi: 1 | Total Jumlah Penghuni: 8', (string) $rows[2][0]);
        $this->assertStringContainsString('Kategori Tamu: VVIP', (string) $rows[3][0]);

        $headerIndex = null;

        foreach ($rows as $index => $row) {
            if (($row[0] ?? null) === 'No') {
                $headerIndex = $index;
                break;
            }
        }

        $this->assertNotNull($headerIndex);
        $this->assertSame(LaporanKamarTerisiService::HEADERS, array_slice($rows[$headerIndex], 0, 12));

        $dataRow = null;

        foreach ($rows as $row) {
            if (($row[4] ?? null) === 'Rombongan Al-Fatih') {
                $dataRow = $row;
                break;
            }
        }

        $this->assertNotNull($dataRow);
        $this->assertSame(1, $dataRow[0]);
        $this->assertSame('KAMAR B-202', $dataRow[1]);
        $this->assertSame('VVIP', $dataRow[5]);
        $this->assertSame(8, $dataRow[6]);
        $this->assertSame('22-12-2026', $dataRow[7]);
        $this->assertSame('25-12-2026', $dataRow[8]);
        $this->assertSame(3, $dataRow[9]);
        $this->assertSame('Admin Laporan', $dataRow[10]);

        $this->assertFalse(collect($rows)->contains(fn (array $row): bool => ($row[4] ?? null) === 'Andi Pratama'));
        $this->assertTrue(collect($rows)->contains(fn (array $row): bool => ($row[0] ?? null) === 'RINGKASAN KATEGORI TAMU'));
    }

    public function test_download_excel_lewat_route_mengembalikan_file_xlsx(): void
    {
        $this->seedLaporan();

        $response = $this->get(route('laporan-kamar-terisi.export', [
            'search' => 'Andi',
        ]));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $disposition = (string) $response->headers->get('content-disposition');
        $this->assertStringContainsString('laporan-kamar-terisi-'.now()->format('Y-m-d').'.xlsx', $disposition);

        $file = $response->baseResponse->getFile();
        $this->assertNotNull($file);
        $this->assertFileExists($file->getPathname());
        $this->assertSame('PK', substr(file_get_contents($file->getPathname()), 0, 2));

        $reader = new Reader;
        $reader->open($file->getPathname());
        $values = [];

        foreach ($reader->getSheetIterator() as $sheet) {
            foreach ($sheet->getRowIterator() as $row) {
                $values[] = array_map(fn ($cell) => $cell->getValue(), $row->getCells());
            }

            break;
        }

        $reader->close();

        $this->assertTrue(collect($values)->contains(fn (array $row): bool => ($row[4] ?? null) === 'Andi Pratama'));
        $this->assertFalse(collect($values)->contains(fn (array $row): bool => ($row[4] ?? null) === 'Rombongan Al-Fatih'));

        $response->baseResponse->deleteFileAfterSend(false);
        @unlink($file->getPathname());
    }

    public function test_pengguna_pengelola_kamar_dapat_mengakses_laporan(): void
    {
        $petugas = User::create([
            'name' => 'Petugas Kamar',
            'email' => 'petugas-kamar-laporan@test.local',
            'password' => 'password',
            'role' => 'petugas',
            'menu_permissions' => ['KamarResource'],
        ]);

        $this->actingAs($petugas);
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        $this->assertTrue(LaporanKamarTerisi::canAccess());
        $this->get('/admin')
            ->assertOk()
            ->assertSee('Laporan Kamar Terisi Tamu')
            ->assertSee(route('filament.admin.pages.laporan-kamar-terisi'), false);
        $this->get('/admin/laporan-kamar-terisi')->assertOk();
    }

    public function test_pengguna_tanpa_izin_tidak_dapat_mengakses_laporan_dan_export(): void
    {
        $petugas = User::create([
            'name' => 'Petugas Lain',
            'email' => 'petugas-lain-laporan@test.local',
            'password' => 'password',
            'role' => 'petugas',
            'menu_permissions' => ['ScanPresensiKegiatan'],
        ]);

        $this->actingAs($petugas);
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        $this->assertFalse(LaporanKamarTerisi::canAccess());
        $this->get('/admin')
            ->assertOk()
            ->assertDontSee('Laporan Kamar Terisi Tamu');
        $this->get('/admin/laporan-kamar-terisi')->assertForbidden();
        $this->get(route('laporan-kamar-terisi.export'))->assertForbidden();
    }

    public function test_tidak_ada_data_menampilkan_ringkasan_nol(): void
    {
        $this->get('/admin/laporan-kamar-terisi')
            ->assertOk()
            ->assertSee('Tidak ada kamar yang sedang terisi sesuai filter.')
            ->assertSee('Total Kamar Terisi');
    }
}
