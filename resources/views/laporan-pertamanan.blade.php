<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pertamanan & Green House</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Times New Roman', serif; background: #f0f3f7; color: #1f2937; padding: 24px; }
        .page { max-width: 900px; margin: 0 auto; background: #fff; border-radius: 8px; padding: 40px 46px; box-shadow: 0 4px 20px rgba(15, 42, 60, 0.12); }
        .kop { text-align: center; border-bottom: 3px double #1e3a5f; padding-bottom: 14px; margin-bottom: 18px; }
        .kop .instansi { font-size: 20px; font-weight: 700; letter-spacing: 1px; color: #1e3a5f; }
        .kop .alamat { font-size: 12px; color: #6b7280; margin-top: 2px; }
        .judul { text-align: center; margin: 10px 0 4px; }
        .judul h2 { text-transform: uppercase; letter-spacing: 2px; font-size: 17px; color: #111827; }
        .judul .sub { font-size: 13px; color: #374151; margin-top: 2px; }
        .filter { background: #f8fafc; border: 1px solid #dbe2ea; border-radius: 8px; padding: 14px 18px; margin: 18px 0 22px; display: flex; align-items: flex-end; gap: 12px; flex-wrap: wrap; font-family: 'Segoe UI', Arial, sans-serif; }
        .filter label { display: block; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: #6b7a8c; font-weight: 700; margin-bottom: 4px; }
        .filter input, .filter select { padding: 8px 12px; border: 1px solid #cfd9e4; border-radius: 6px; font-size: 13px; min-width: 150px; background: #fff; color: #1e3a5f; }
        .filter button { padding: 8px 22px; background: #1e3a5f; color: #fff; border: none; border-radius: 6px; font-size: 13px; font-weight: 700; cursor: pointer; font-family: 'Segoe UI', Arial, sans-serif; }
        .filter a { padding: 8px 14px; color: #1e3a5f; font-size: 12px; font-weight: 700; text-decoration: none; border: 1px solid #cfd9e4; border-radius: 6px; font-family: 'Segoe UI', Arial, sans-serif; }
        .info { font-size: 13px; margin-bottom: 18px; line-height: 1.9; }
        .info table { width: 100%; }
        .info td { padding: 2px 0; vertical-align: top; }
        .info td:first-child { width: 220px; font-weight: 700; }
        .summary { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-bottom: 22px; font-family: 'Segoe UI', Arial, sans-serif; }
        .summary-item { border: 1px solid #dbe2ea; border-radius: 8px; padding: 12px 14px; background: #f9fbfd; text-align: center; }
        .summary-item .label { font-size: 10px; text-transform: uppercase; letter-spacing: 1px; color: #6b7a8c; font-weight: 700; }
        .summary-item .value { font-size: 16px; font-weight: 800; color: #1e3a5f; margin-top: 4px; }
        .summary-item.uang .value { color: #b45309; }
        h3.bagian { font-size: 14px; text-transform: uppercase; letter-spacing: 1px; color: #1e3a5f; border-left: 4px solid #1e3a5f; padding-left: 10px; margin: 22px 0 10px; }
        h3.bagian.merah { border-left-color: #b45309; }
        table.data { width: 100%; border-collapse: collapse; font-size: 12.5px; }
        table.data thead th { background: #1e3a5f; color: #fff; padding: 8px 8px; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; border: 1px solid #1e3a5f; text-align: center; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        table.data tbody td { padding: 7px 8px; border: 1px solid #d4dbe3; vertical-align: middle; }
        table.data tbody td.num { text-align: right; white-space: nowrap; }
        table.data tbody td.center { text-align: center; }
        table.data tfoot td { padding: 8px; border: 1px solid #1e3a5f; font-weight: 700; background: #eef3f8; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        table.data tfoot td.right { text-align: right; }
        .foto-bagian { margin-top: 14px; }
        .foto-bagian .foto-judul { font-size: 12px; font-weight: 700; color: #1e3a5f; margin-bottom: 8px; }
        .foto-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 12px; }
        .foto-card { border: 1px solid #d4dbe3; border-radius: 6px; overflow: hidden; background: #f9fbfd; break-inside: avoid; }
        .foto-card img { width: 100%; height: 130px; object-fit: cover; display: block; border-bottom: 1px solid #e2e8f0; }
        .foto-card .foto-caption { padding: 5px 8px; font-size: 10.5px; color: #4b5563; line-height: 1.35; }
        .foto-kosong { font-size: 12px; color: #9aa7b5; font-style: italic; }
        .rekapitulasi { width: 100%; border-collapse: collapse; font-size: 13px; margin-top: 10px; }
        .rekapitulasi td, .rekapitulasi th { border: 1px solid #cbd5e1; padding: 9px 12px; }
        .rekapitulasi th { background: #f1f5f9; text-align: left; width: 250px; font-weight: 700; }
        .rekapitulasi td { text-align: right; font-weight: 600; }
        .rekapitulasi tr.saldo td { background: #fef3c7; font-weight: 800; color: #92400e; }
        .ttd { display: flex; justify-content: space-between; gap: 40px; margin-top: 34px; font-size: 13px; text-align: center; }
        .ttd .blok { flex: 1; }
        .ttd .jabatan { font-weight: 700; margin-bottom: 6px; }
        .ttd .nama { margin-top: 78px; font-weight: 700; text-decoration: underline; }
        .ttd .nip { font-size: 12px; margin-top: 2px; }
        .footer { margin-top: 22px; display: flex; justify-content: space-between; font-size: 11px; color: #8a99a8; border-top: 1px solid #e2e8f0; padding-top: 10px; }
        .btn-print { display: block; margin: 18px auto 0; padding: 11px 34px; background: linear-gradient(135deg, #1e3a5f, #2d6a9f); color: #fff; border: none; border-radius: 8px; font-size: 14px; font-weight: 700; cursor: pointer; font-family: 'Segoe UI', Arial, sans-serif; box-shadow: 0 4px 14px rgba(30, 58, 95, 0.25); }
        .empty { text-align: center; color: #9aa7b5; padding: 26px; border: 1px dashed #cbd5e1; border-radius: 8px; font-size: 13px; }
        @media print {
            body { background: #fff; padding: 0; }
            .page { box-shadow: none; border-radius: 0; padding: 0; max-width: 100%; }
            .filter, .btn-print { display: none !important; }
            .summary, .ttd, .kop { break-inside: avoid; }
            table.data tr, table.data thead, .rekapitulasi tr { break-inside: avoid; }
            @page { margin: 0.6in; }
        }
    </style>
</head>
<body>
    <div class="page">

        <div class="kop">
            <div class="instansi">{{ strtoupper(config('app.name')) }}</div>
            <div class="alamat">Bidang Pertamanan &amp; Green House</div>
        </div>

        <div class="judul">
            <h2>Laporan Bulanan Pertamanan &amp; Green House</h2>
            <div class="sub">Periode {{ $dari->translatedFormat('d F Y') }} s.d. {{ $sampai->translatedFormat('d F Y') }}</div>
        </div>

        <form method="get" action="{{ route('pertamanan-laporan') }}" class="filter">
            <div>
                <label>Bulan</label>
                <input type="month" name="bulan" value="{{ $dari->format('Y-m') }}">
            </div>
            <div>
                <button type="submit">Tampilkan</button>
            </div>
        </form>

        @php
            $rupiah = fn ($v) => 'Rp ' . number_format((float) $v, 0, ',', '.');
            $fotoUrl = fn ($path) => $path ? \Illuminate\Support\Facades\Storage::disk('public')->url($path) : null;
            $fotoCard = fn ($rekam, $label) => ($rekam->dokumentasi)
                ? '<div class="foto-card">
                    <img src="'.e($fotoUrl($rekam->dokumentasi)).'" alt="Foto">
                    <div class="foto-caption"><strong>'.e($label).'</strong>'
                    .($rekam->tanggal ? ' • '.e($rekam->tanggal->format('d M Y')) : '')
                    .(isset($rekam->lokasi?->nama) ? ' • '.e($rekam->lokasi->nama) : '')
                    .'</div></div>'
                : '';
        @endphp

        <div class="info">
            <table>
                <tr>
                    <td>Nomor</td>
                    <td>: {{ strtoupper(config('app.name')) }}/PERTAMANAN/{{ $dari->format('Y/m') }}</td>
                </tr>
                <tr>
                    <td>Lokasi Terdaftar</td>
                    <td>: {{ $lokasiCount }} lokasi (green house &amp; lahan)</td>
                </tr>
                <tr>
                    <td>Periode</td>
                    <td>: {{ $dari->translatedFormat('d F Y') }} s.d. {{ $sampai->translatedFormat('d F Y') }}</td>
                </tr>
                <tr>
                    <td>Koordinator</td>
                    <td>: Koordinator Bidang Pertamanan &amp; Green House</td>
                </tr>
            </table>
        </div>

        <div class="summary">
            <div class="summary-item">
                <div class="label">Total Kegiatan</div>
                <div class="value">{{ $kegiatan->count() }}</div>
            </div>
            <div class="summary-item uang">
                <div class="label">Nilai Hasil</div>
                <div class="value">{{ $rupiah($hasil->sum('total')) }}</div>
            </div>
            <div class="summary-item">
                <div class="label">Transaksi Kas</div>
                <div class="value">{{ $pemasukan->count() + $pengeluaran->count() }}</div>
            </div>
            <div class="summary-item uang">
                <div class="label">Saldo Kas Akhir</div>
                <div class="value">{{ $rupiah($saldoAkhir) }}</div>
            </div>
        </div>

        <h3 class="bagian">A. Kegiatan Pertamanan</h3>
        @if($kegiatan->isEmpty())
            <div class="empty">Tidak ada kegiatan pada periode ini.</div>
        @else
            <table class="data">
                <thead>
                    <tr>
                        <th style="width:40px;">No</th>
                        <th style="width:90px;">Tanggal</th>
                        <th>Lokasi</th>
                        <th>Jenis Kegiatan</th>
                        <th>Tanaman / Objek</th>
                        <th>Petugas</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($kegiatan as $i => $k)
                        <tr>
                            <td class="center">{{ $i + 1 }}</td>
                            <td>{{ $k->tanggal->format('d M Y') }}</td>
                            <td>{{ $k->lokasi?->nama }}</td>
                            <td>{{ \App\Models\PertamananKegiatan::jenisKegiatanLabels()[$k->jenis_kegiatan] ?? $k->jenis_kegiatan }}</td>
                            <td>{{ $k->nama_tanaman ?: '-' }}</td>
                            <td>{{ $k->petugas ?: '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="foto-bagian">
                <div class="foto-judul">Foto Dokumentasi Kegiatan</div>
                @php $fotos = $kegiatan->filter(fn ($k) => $k->dokumentasi); @endphp
                @if ($fotos->isEmpty())
                    <div class="foto-kosong">Tidak ada foto kegiatan pada periode ini.</div>
                @else
                    <div class="foto-grid">
                        @foreach ($fotos as $k)
                            {!! $fotoCard($k, \App\Models\PertamananKegiatan::jenisKegiatanLabels()[$k->jenis_kegiatan] ?? $k->jenis_kegiatan) !!}
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        <h3 class="bagian merah">B. Hasil Green House</h3>
        @if($hasil->isEmpty())
            <div class="empty">Tidak ada hasil pada periode ini.</div>
        @else
            <table class="data">
                <thead>
                    <tr>
                        <th style="width:40px;">No</th>
                        <th style="width:90px;">Tanggal</th>
                        <th>Kategori</th>
                        <th>Nama Hasil</th>
                        <th>Jumlah</th>
                        <th>Total (Rp)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($hasil as $i => $h)
                        <tr>
                            <td class="center">{{ $i + 1 }}</td>
                            <td>{{ $h->tanggal->format('d M Y') }}</td>
                            <td>{{ \App\Models\PertamananHasil::kategoriLabels()[$h->kategori] ?? $h->kategori }}</td>
                            <td>{{ $h->nama_hasil }}</td>
                            <td class="center">{{ $h->jumlah . ($h->satuan ? ' '.$h->satuan : '') }}</td>
                            <td class="num">{{ $rupiah($h->total) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="5">Total Nilai Hasil</td>
                        <td class="right">{{ $rupiah($hasil->sum('total')) }}</td>
                    </tr>
                </tfoot>
            </table>

            <div class="foto-bagian">
                <div class="foto-judul">Foto Dokumentasi Hasil</div>
                @php $fotos = $hasil->filter(fn ($h) => $h->dokumentasi); @endphp
                @if ($fotos->isEmpty())
                    <div class="foto-kosong">Tidak ada foto hasil pada periode ini.</div>
                @else
                    <div class="foto-grid">
                        @foreach ($fotos as $h)
                            {!! $fotoCard($h, $h->nama_hasil) !!}
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        <h3 class="bagian">C. Rekapitulasi Kas Kecil</h3>
        <table class="rekapitulasi">
            <tr>
                <th>Saldo Awal Kas Kecil</th>
                <td>{{ $rupiah($saldoAwal) }}</td>
            </tr>
            <tr>
                <th>(+) Penerimaan / Pemasukan</th>
                <td>{{ $rupiah($totalPemasukan) }}</td>
            </tr>
            <tr>
                <th>&nbsp;&nbsp;&nbsp;Jumlah Kas</th>
                <td>{{ $rupiah($saldoAwal + $totalPemasukan) }}</td>
            </tr>
            <tr>
                <th>(–) Pengeluaran / Penggunaan</th>
                <td>{{ $rupiah($totalPengeluaran) }}</td>
            </tr>
            <tr class="saldo">
                <th>Saldo Akhir Kas Kecil</th>
                <td>{{ $rupiah($saldoAkhir) }}</td>
            </tr>
        </table>

        <div class="ttd">
            <div class="blok">
                <div class="jabatan">Mengetahui,<br>Pengasuh Pimpinan Pondok</div>
                <div class="nama">................................</div>
                <div class="nip">NIP. / No. Identitas</div>
            </div>
            <div class="blok">
                <div class="jabatan">Koordinator Pertamanan &amp; Green House,</div>
                <div class="nama">................................</div>
                <div class="nip">NIP. / No. Identitas</div>
            </div>
        </div>

        <div class="footer">
            <span>Dicetak: {{ now()->format('d M Y H:i') }} WIB</span>
            <span>Data: {{ $kegiatan->count() }} kegiatan, {{ $hasil->count() }} hasil, {{ $pemasukan->count() + $pengeluaran->count() }} transaksi kas</span>
        </div>

    </div>

    <button class="btn-print" onclick="window.print()">Cetak Laporan</button>
</body>
</html>
