<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LPJ Kas Kecil - Unit Kesehatan</title>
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

        .info {
            font-size: 13px;
            margin-bottom: 18px;
            line-height: 1.9;
        }
        .info table { width: 100%; }
        .info td { padding: 2px 0; vertical-align: top; }
        .info td:first-child { width: 220px; font-weight: 700; }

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
        .summary-item.saldo-akhir .value { color: #b45309; }

        h3.bagian {
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #1e3a5f;
            border-left: 4px solid #1e3a5f;
            padding-left: 10px;
            margin: 20px 0 10px;
        }
        h3.bagian.merah { border-left-color: #b45309; }

        table.data {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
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

        .rekapitulasi {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            margin-top: 16px;
        }
        .rekapitulasi td, .rekapitulasi th {
            border: 1px solid #cbd5e1;
            padding: 9px 12px;
        }
        .rekapitulasi th {
            background: #f1f5f9;
            text-align: left;
            width: 250px;
            font-weight: 700;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .rekapitulasi td { text-align: right; font-weight: 600; }
        .rekapitulasi tr.saldo td { background: #fef3c7; font-weight: 800; color: #92400e; }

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
            <div class="alamat">Unit Kesehatan (UKP)</div>
        </div>

        <div class="judul">
            <h2>Laporan Pertanggungjawaban (LPJ) Kas Kecil</h2>
            <div class="sub">Periode {{ $dari->translatedFormat('d F Y') }} s.d. {{ $sampai->translatedFormat('d F Y') }}</div>
        </div>

        <form method="get" action="{{ route('kas-kecil-lpj') }}" class="filter">
            <div>
                <label>Dari Tanggal</label>
                <input type="date" name="dari" value="{{ $dari->format('Y-m-d') }}">
            </div>
            <div>
                <label>Sampai Tanggal</label>
                <input type="date" name="sampai" value="{{ $sampai->format('Y-m-d') }}">
            </div>
            <div>
                <label>Unit UKP</label>
                <select name="unit">
                    <option value="">Semua Unit</option>
                    @foreach($unitList as $u)
                        <option value="{{ $u->id }}" {{ (string) $unit === (string) $u->id ? 'selected' : '' }}>{{ $u->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <button type="submit">Tampilkan</button>
            </div>
            <div>
                <a href="{{ route('kas-kecil-lpj') }}">Reset</a>
            </div>
        </form>

        @php
            $rupiah = fn ($v) => 'Rp ' . number_format((float) $v, 0, ',', '.');
        @endphp

        <div class="info">
            <table>
                <tr>
                    <td>Nomor</td>
                    <td>: {{ strtoupper(config('app.name')) }}/UKP/KAS-KECIL/{{ now()->format('m/Y') }}</td>
                </tr>
                <tr>
                    <td>Periode</td>
                    <td>: {{ $dari->translatedFormat('d F Y') }} s.d. {{ $sampai->translatedFormat('d F Y') }}</td>
                </tr>
                <tr>
                    <td>Unit UKP</td>
                    <td>: {{ $unit ? ($unitList->firstWhere('id', $unit)?->nama ?? '-') : 'Semua Unit' }}</td>
                </tr>
                <tr>
                    <td>Pemegang Kas Kecil</td>
                    <td>: Bendahara UKP</td>
                </tr>
            </table>
        </div>

        <div class="summary">
            <div class="summary-item">
                <div class="label">Saldo Awal</div>
                <div class="value">{{ $rupiah($saldoAwal) }}</div>
            </div>
            <div class="summary-item">
                <div class="label">Total Pemasukan</div>
                <div class="value">{{ $rupiah($totalPemasukan) }}</div>
            </div>
            <div class="summary-item">
                <div class="label">Total Pengeluaran</div>
                <div class="value">{{ $rupiah($totalPengeluaran) }}</div>
            </div>
            <div class="summary-item saldo-akhir">
                <div class="label">Saldo Akhir</div>
                <div class="value">{{ $rupiah($saldoAkhir) }}</div>
            </div>
        </div>

        <h3 class="bagian">A. Pemasukan (Debit)</h3>
        @if($pemasukan->isEmpty())
            <div class="empty">Tidak ada pemasukan pada periode ini.</div>
        @else
            <table class="data">
                <thead>
                    <tr>
                        <th style="width:40px;">No</th>
                        <th style="width:95px;">Tanggal</th>
                        <th>Uraian</th>
                        <th style="width:55px;">Bukti</th>
                        <th style="width:130px;">Jumlah (Rp)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pemasukan as $i => $r)
                        <tr>
                            <td class="center">{{ $i + 1 }}</td>
                            <td>{{ $r->tanggal->format('d M Y') }}</td>
                            <td>{{ $r->keterangan }}</td>
                            <td class="center">{{ $r->bukti_kwitansi ? 'Ada' : '-' }}</td>
                            <td class="num">{{ $rupiah($r->nominal) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="4">Total Pemasukan</td>
                        <td class="right">{{ $rupiah($totalPemasukan) }}</td>
                    </tr>
                </tfoot>
            </table>
        @endif

        <h3 class="bagian merah">B. Pengeluaran (Kredit)</h3>
        @if($pengeluaran->isEmpty())
            <div class="empty">Tidak ada pengeluaran pada periode ini.</div>
        @else
            <table class="data">
                <thead>
                    <tr>
                        <th style="width:40px;">No</th>
                        <th style="width:95px;">Tanggal</th>
                        <th>Uraian</th>
                        <th style="width:55px;">Kwitansi</th>
                        <th style="width:130px;">Jumlah (Rp)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pengeluaran as $i => $r)
                        <tr>
                            <td class="center">{{ $i + 1 }}</td>
                            <td>{{ $r->tanggal->format('d M Y') }}</td>
                            <td>{{ $r->keterangan }}</td>
                            <td class="center">{{ $r->bukti_kwitansi ? 'Ada' : '-' }}</td>
                            <td class="num">{{ $rupiah($r->nominal) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="4">Total Pengeluaran</td>
                        <td class="right">{{ $rupiah($totalPengeluaran) }}</td>
                    </tr>
                </tfoot>
            </table>
        @endif

        <h3 class="bagian">C. Rekapitulasi</h3>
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
                <div class="jabatan">{{ $unit && $unitList->firstWhere('id', $unit) ? 'Kepala UKP, ' : 'Bendahara Kas Kecil, ' }}{{ $unit && $unitList->firstWhere('id', $unit) ? '' : '' }}</div>
                <div class="nama">................................</div>
                <div class="nip">NIP. / No. Identitas</div>
            </div>
        </div>

        <div class="footer">
            <span>Dicetak: {{ now()->format('d M Y H:i') }} WIB</span>
            <span>Total Transaksi: {{ $transactions->count() }} ({{ $pemasukan->count() }} masuk / {{ $pengeluaran->count() }} keluar)</span>
        </div>

    </div>

    <button class="btn-print" onclick="window.print()">Cetak LPJ</button>
</body>
</html>