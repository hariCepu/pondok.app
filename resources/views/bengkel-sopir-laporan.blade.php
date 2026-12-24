<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Bengkel & Sopir</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Times New Roman', serif;
            background: #f0f3f7;
            color: #1f2937;
            padding: 24px;
        }
        .page {
            max-width: 900px;
            margin: 0 auto;
            background: #fff;
            border-radius: 8px;
            padding: 40px 46px;
            box-shadow: 0 4px 20px rgba(15, 42, 60, 0.12);
        }

        .kop {
            text-align: center;
            border-bottom: 3px double #1e3a5f;
            padding-bottom: 14px;
            margin-bottom: 18px;
        }
        .kop .instansi { font-size: 20px; font-weight: 700; letter-spacing: 1px; color: #1e3a5f; }
        .kop .alamat { font-size: 12px; color: #6b7280; margin-top: 2px; }

        .judul {
            text-align: center;
            margin: 10px 0 4px;
        }
        .judul h2 {
            text-transform: uppercase;
            letter-spacing: 2px;
            font-size: 17px;
            color: #111827;
        }
        .judul .sub { font-size: 13px; color: #374151; margin-top: 2px; }

        .filter {
            background: #f8fafc;
            border: 1px solid #dbe2ea;
            border-radius: 8px;
            padding: 14px 18px;
            margin: 18px 0 22px;
            display: flex;
            align-items: flex-end;
            gap: 12px;
            flex-wrap: wrap;
            font-family: 'Segoe UI', Arial, sans-serif;
        }
        .filter label {
            display: block;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #6b7a8c;
            font-weight: 700;
            margin-bottom: 4px;
        }
        .filter input, .filter select {
            padding: 8px 12px;
            border: 1px solid #cfd9e4;
            border-radius: 6px;
            font-size: 13px;
            min-width: 150px;
            background: #fff;
            color: #1e3a5f;
        }
        .filter button {
            padding: 8px 22px;
            background: #1e3a5f;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            font-family: 'Segoe UI', Arial, sans-serif;
        }
        .filter a {
            padding: 8px 14px;
            color: #1e3a5f;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            border: 1px solid #cfd9e4;
            border-radius: 6px;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-bottom: 22px;
            font-family: 'Segoe UI', Arial, sans-serif;
        }
        .summary-item {
            border: 1px solid #dbe2ea;
            border-radius: 8px;
            padding: 12px 14px;
            background: #f9fbfd;
            text-align: center;
        }
        .summary-item .label {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #6b7a8c;
            font-weight: 700;
        }
        .summary-item .value {
            font-size: 16px;
            font-weight: 800;
            color: #1e3a5f;
            margin-top: 4px;
        }
        .summary-item.uang .value { color: #b45309; }

        .info {
            font-size: 13px;
            margin-bottom: 18px;
            line-height: 1.9;
        }
        .info table { width: 100%; }
        .info td { padding: 2px 0; vertical-align: top; }
        .info td:first-child { width: 220px; font-weight: 700; }

        h3.bagian {
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #1e3a5f;
            border-left: 4px solid #1e3a5f;
            padding-left: 10px;
            margin: 22px 0 10px;
        }
        h3.bagian.merah { border-left-color: #b45309; }

        table.data {
            width: 100%;
            border-collapse: collapse;
            font-size: 12.5px;
        }
        table.data thead th {
            background: #1e3a5f;
            color: #fff;
            padding: 8px 8px;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            border: 1px solid #1e3a5f;
            text-align: center;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        table.data tbody td {
            padding: 7px 8px;
            border: 1px solid #d4dbe3;
            vertical-align: middle;
        }
        table.data tbody td.num { text-align: right; white-space: nowrap; }
        table.data tbody td.center { text-align: center; }
        table.data tfoot td {
            padding: 8px;
            border: 1px solid #1e3a5f;
            font-weight: 700;
            background: #eef3f8;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        table.data tfoot td.right { text-align: right; }

        .ttd {
            display: flex;
            justify-content: space-between;
            gap: 40px;
            margin-top: 34px;
            font-size: 13px;
            text-align: center;
        }
        .ttd .blok { flex: 1; }
        .ttd .jabatan { font-weight: 700; margin-bottom: 6px; }
        .ttd .nama { margin-top: 78px; font-weight: 700; text-decoration: underline; }
        .ttd .nip { font-size: 12px; margin-top: 2px; }

        .footer {
            margin-top: 22px;
            display: flex;
            justify-content: space-between;
            font-size: 11px;
            color: #8a99a8;
            border-top: 1px solid #e2e8f0;
            padding-top: 10px;
        }

        .btn-print {
            display: block;
            margin: 18px auto 0;
            padding: 11px 34px;
            background: linear-gradient(135deg, #1e3a5f, #2d6a9f);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            font-family: 'Segoe UI', Arial, sans-serif;
            box-shadow: 0 4px 14px rgba(30, 58, 95, 0.25);
        }

        .empty {
            text-align: center;
            color: #9aa7b5;
            padding: 26px;
            border: 1px dashed #cbd5e1;
            border-radius: 8px;
            font-size: 13px;
        }

        .foto-bagian {
            margin-top: 14px;
        }
        .foto-bagian .foto-judul {
            font-size: 12px;
            font-weight: 700;
            color: #1e3a5f;
            margin-bottom: 8px;
        }
        .foto-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 12px;
        }
        .foto-card {
            border: 1px solid #d4dbe3;
            border-radius: 6px;
            overflow: hidden;
            background: #f9fbfd;
            break-inside: avoid;
        }
        .foto-card img {
            width: 100%;
            height: 130px;
            object-fit: cover;
            display: block;
            border-bottom: 1px solid #e2e8f0;
        }
        .foto-card .foto-caption {
            padding: 5px 8px;
            font-size: 10.5px;
            color: #4b5563;
            line-height: 1.35;
        }
        .foto-kosong {
            font-size: 12px;
            color: #9aa7b5;
            font-style: italic;
        }

        @media print {
            body { background: #fff; padding: 0; }
            .page { box-shadow: none; border-radius: 0; padding: 0; max-width: 100%; }
            .filter, .btn-print { display: none !important; }
            .summary, .ttd, .kop { break-inside: avoid; }
            table.data tr, table.data thead { break-inside: avoid; }
            @page { margin: 0.6in; }
        }
    </style>
</head>
<body>
    <div class="page">

        <div class="kop">
            <div class="instansi">{{ strtoupper(config('app.name')) }}</div>
            <div class="alamat">Bidang Bengkel & Sopir</div>
        </div>

        <div class="judul">
            <h2>Laporan Bulanan Bengkel & Sopir</h2>
            <div class="sub">Periode {{ $dari->translatedFormat('d F Y') }} s.d. {{ $sampai->translatedFormat('d F Y') }}</div>
        </div>

        <form method="get" action="{{ route('bengkel-sopir-laporan') }}" class="filter">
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
            $kegiatanFoto = fn ($rekam, $label) => ($rekam->foto_kegiatan)
                ? '<div class="foto-card">
                    <img src="'.e($fotoUrl($rekam->foto_kegiatan)).'" alt="Foto Kegiatan">
                    <div class="foto-caption"><strong>'.e($label).'</strong>'
                    .($rekam->tanggal ? ' • '.e($rekam->tanggal->format('d M Y')) : '')
                    .($rekam->kendaraan?->no_plat ? ' • '.e($rekam->kendaraan->no_plat) : '')
                    .'</div></div>'
                : '';
            $rekamFoto = fn ($rekam, $label) => ($rekam->foto_kegiatan)
                ? '<div class="foto-card">
                    <img src="'.e($fotoUrl($rekam->foto_kegiatan)).'" alt="Foto Kegiatan">
                    <div class="foto-caption"><strong>'.e($label).'</strong>'
                    .($rekam->tanggal ? ' • '.e($rekam->tanggal->format('d M Y')) : '')
                    .($rekam->kendaraan?->no_plat ? ' • '.e($rekam->kendaraan->no_plat) : '')
                    .'</div></div>'
                : '';
        @endphp

        <div class="info">
            <table>
                <tr>
                    <td>Nomor</td>
                    <td>: {{ strtoupper(config('app.name')) }}/BENGKEL/{{ $dari->format('Y/m') }}</td>
                </tr>
                <tr>
                    <td>Periode</td>
                    <td>: {{ $dari->translatedFormat('d F Y') }} s.d. {{ $sampai->translatedFormat('d F Y') }}</td>
                </tr>
                <tr>
                    <td>Koordinator Bengkel</td>
                    <td>: Koordinator Bidang Bengkel & Sopir</td>
                </tr>
            </table>
        </div>

        <div class="summary">
            <div class="summary-item">
                <div class="label">Total Perbaikan</div>
                <div class="value">{{ $perbaikan->count() }}</div>
            </div>
            <div class="summary-item uang">
                <div class="label">Biaya Perbaikan</div>
                <div class="value">{{ $rupiah($perbaikan->sum('biaya')) }}</div>
            </div>
            <div class="summary-item">
                <div class="label">Total Pencucian</div>
                <div class="value">{{ $pencucian->count() }}</div>
            </div>
            <div class="summary-item uang">
                <div class="label">Biaya Pencucian</div>
                <div class="value">{{ $rupiah($pencucian->sum('biaya')) }}</div>
            </div>
        </div>

        <h3 class="bagian">A. Perbengkelan</h3>
        @if($perbaikan->isEmpty())
            <div class="empty">Tidak ada perbaikan pada periode ini.</div>
        @else
            <table class="data">
                <thead>
                    <tr>
                        <th style="width:40px;">No</th>
                        <th style="width:90px;">Tanggal</th>
                        <th>Kendaraan</th>
                        <th>Jenis Perbaikan</th>
                        <th>Bengkel</th>
                        <th style="width:55px;">Status</th>
                        <th style="width:120px;">Biaya (Rp)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($perbaikan as $i => $p)
                        <tr>
                            <td class="center">{{ $i + 1 }}</td>
                            <td>{{ $p->tanggal->format('d M Y') }}</td>
                            <td>{{ $p->kendaraan?->no_plat }} — {{ $p->kendaraan?->merk }}</td>
                            <td>{{ $p->jenisPerbaikan?->nama }}</td>
                            <td>{{ $p->nama_bengkel ?: (\App\Models\Perbengkelan::kategoriLabels()[$p->kategori_bengkel] ?? $p->kategori_bengkel) }}</td>
                            <td class="center">{{ \App\Models\Perbengkelan::statusLabels()[$p->status] ?? $p->status }}</td>
                            <td class="num">{{ $rupiah($p->biaya) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="6">Total Biaya Perbaikan</td>
                        <td class="right">{{ $rupiah($perbaikan->sum('biaya')) }}</td>
                    </tr>
                </tfoot>
            </table>
        @endif

        <div class="foto-bagian">
            <div class="foto-judul">Foto Kegiatan Perbengkelan</div>
            @php $fotos = $perbaikan->filter(fn ($p) => $p->foto_kegiatan); @endphp
            @if ($fotos->isEmpty())
                <div class="foto-kosong">Tidak ada foto kegiatan perbengkelan pada periode ini.</div>
            @else
                <div class="foto-grid">
                    @foreach ($fotos as $p)
                        {!! $rekamFoto($p, ($p->jenisPerbaikan?->nama ?? 'Perbaikan')) !!}
                    @endforeach
                </div>
            @endif
        </div>

        <h3 class="bagian merah">B. Kegiatan Sopir</h3>
        @if($kegiatan->isEmpty())
            <div class="empty">Tidak ada kegiatan sopir pada periode ini.</div>
        @else
            <table class="data">
                <thead>
                    <tr>
                        <th style="width:40px;">No</th>
                        <th style="width:90px;">Tanggal</th>
                        <th>Kendaraan</th>
                        <th>Jenis Kegiatan</th>
                        <th>Tujuan</th>
                        <th>Sopir</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($kegiatan as $i => $k)
                        <tr>
                            <td class="center">{{ $i + 1 }}</td>
                            <td>{{ $k->tanggal->format('d M Y') }}</td>
                            <td>{{ $k->kendaraan?->no_plat }}</td>
                            <td>{{ \App\Models\KegiatanSopir::jenisKegiatanLabels()[$k->jenis_kegiatan] ?? $k->jenis_kegiatan }}</td>
                            <td>{{ $k->tujuan }}</td>
                            <td>{{ $k->sopir?->nama }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        <div class="foto-bagian">
            <div class="foto-judul">Foto Kegiatan Sopir</div>
            @php $fotos = $kegiatan->filter(fn ($k) => $k->foto_kegiatan); @endphp
            @if ($fotos->isEmpty())
                <div class="foto-kosong">Tidak ada foto kegiatan sopir pada periode ini.</div>
            @else
                <div class="foto-grid">
                    @foreach ($fotos as $k)
                        {!! $kegiatanFoto($k, ($k->jenis_kegiatan ? \App\Models\KegiatanSopir::jenisKegiatanLabels()[$k->jenis_kegiatan] ?? $k->jenis_kegiatan : 'Kegiatan')) !!}
                    @endforeach
                </div>
            @endif
        </div>

        <h3 class="bagian">C. Pemakaian Kendaraan</h3>
        @if($pemakaian->isEmpty())
            <div class="empty">Tidak ada pemakaian kendaraan pada periode ini.</div>
        @else
            <table class="data">
                <thead>
                    <tr>
                        <th style="width:40px;">No</th>
                        <th style="width:90px;">Tanggal</th>
                        <th>Kendaraan</th>
                        <th>Keperluan</th>
                        <th>Peminjam</th>
                        <th>Sopir</th>
                        <th style="width:55px;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pemakaian as $i => $pk)
                        <tr>
                            <td class="center">{{ $i + 1 }}</td>
                            <td>{{ $pk->tanggal->format('d M Y') }}</td>
                            <td>{{ $pk->kendaraan?->no_plat }}</td>
                            <td>{{ $pk->keperluan }}</td>
                            <td>{{ $pk->peminjam?->nama }}</td>
                            <td>{{ $pk->sopir?->nama }}</td>
                            <td class="center">{{ \App\Models\PemakaianKendaraan::statusLabels()[$pk->status] ?? $pk->status }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        <h3 class="bagian merah">D. Pencucian Kendaraan</h3>
        @if($pencucian->isEmpty())
            <div class="empty">Tidak ada pencucian kendaraan pada periode ini.</div>
        @else
            <table class="data">
                <thead>
                    <tr>
                        <th style="width:40px;">No</th>
                        <th style="width:90px;">Tanggal</th>
                        <th>Kendaraan</th>
                        <th>Jenis Cuci</th>
                        <th>Tempat</th>
                        <th>Biaya (Rp)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pencucian as $i => $c)
                        <tr>
                            <td class="center">{{ $i + 1 }}</td>
                            <td>{{ $c->tanggal->format('d M Y') }}</td>
                            <td>{{ $c->kendaraan?->no_plat }}</td>
                            <td>{{ \App\Models\PencucianKendaraan::jenisCuciLabels()[$c->jenis_cuci] ?? $c->jenis_cuci }}</td>
                            <td>{{ $c->nama_tempat_cuci ?: (\App\Models\PencucianKendaraan::kategoriTempatLabels()[$c->kategori_tempat] ?? $c->kategori_tempat) }}</td>
                            <td class="num">{{ $rupiah($c->biaya) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="5">Total Biaya Pencucian</td>
                        <td class="right">{{ $rupiah($pencucian->sum('biaya')) }}</td>
                    </tr>
                </tfoot>
            </table>
        @endif

        <div class="foto-bagian">
            <div class="foto-judul">Foto Kegiatan Pencucian</div>
            @php $fotos = $pencucian->filter(fn ($c) => $c->foto_kegiatan); @endphp
            @if ($fotos->isEmpty())
                <div class="foto-kosong">Tidak ada foto kegiatan pencucian pada periode ini.</div>
            @else
                <div class="foto-grid">
                    @foreach ($fotos as $c)
                        {!! $rekamFoto($c, ($c->jenis_cuci ? \App\Models\PencucianKendaraan::jenisCuciLabels()[$c->jenis_cuci] ?? $c->jenis_cuci : 'Pencucian')) !!}
                    @endforeach
                </div>
            @endif
        </div>

        <div class="ttd">
            <div class="blok">
                <div class="jabatan">Mengetahui,<br>Pengasuh Pimpinan Pondok</div>
                <div class="nama">................................</div>
                <div class="nip">NIP. / No. Identitas</div>
            </div>
            <div class="blok">
                <div class="jabatan">Koordinator Bengkel & Sopir,</div>
                <div class="nama">................................</div>
                <div class="nip">NIP. / No. Identitas</div>
            </div>
        </div>

        <div class="footer">
            <span>Dicetak: {{ now()->format('d M Y H:i') }} WIB</span>
            <span>Data: {{ $perbaikan->count() }} perbaikan, {{ $kegiatan->count() }} kegiatan, {{ $pemakaian->count() }} pemakaian, {{ $pencucian->count() }} pencucian</span>
        </div>

    </div>

    <button class="btn-print" onclick="window.print()">Cetak Laporan</button>
</body>
</html>