<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Masuk Keluar Tamu</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f2f5f9;
            color: #333;
            padding: 30px;
        }
        .page { max-width: 1400px; margin: 0 auto; }

        .header {
            background: linear-gradient(135deg, #14532d 0%, #16a34a 100%);
            border-radius: 16px;
            padding: 28px 36px;
            color: #fff;
            margin-bottom: 24px;
            box-shadow: 0 10px 30px rgba(20, 83, 45, 0.25);
            position: relative;
            overflow: hidden;
        }
        .header::after {
            content: '';
            position: absolute;
            right: -60px; top: -60px;
            width: 220px; height: 220px;
            background: rgba(255,255,255,0.08);
            border-radius: 50%;
        }
        .header h1 { font-size: 26px; letter-spacing: 3px; text-transform: uppercase; margin-bottom: 4px; }
        .header .sub { font-size: 13px; color: rgba(255,255,255,0.85); letter-spacing: 2px; }
        .header .badge-wrapper { margin-top: 14px; display: flex; gap: 10px; flex-wrap: wrap; align-items: center; }
        .header .row-label {
            display: inline-block; padding: 6px 18px;
            background: rgba(255,255,255,0.18);
            border: 1px solid rgba(255,255,255,0.4);
            border-radius: 14px;
            font-size: 13px; font-weight: 600; letter-spacing: 1px;
        }
        .header .periode-range { font-size: 13px; color: rgba(255,255,255,0.9); }

        .filter {
            background: #fff; border-radius: 14px; padding: 16px 22px;
            margin-bottom: 22px;
            display: flex; align-items: flex-end; gap: 14px; flex-wrap: wrap;
            box-shadow: 0 4px 14px rgba(30,58,95,0.08);
            border: 1px solid #e6ecf3;
        }
        .filter label {
            display: block; font-size: 11px; text-transform: uppercase;
            letter-spacing: 1px; color: #8aa0b8; font-weight: 700; margin-bottom: 6px;
        }
        .filter select, .filter input {
            padding: 9px 14px; border: 1px solid #d3dce8; border-radius: 8px;
            font-size: 14px; min-width: 180px; background: #fafcff; color: #1e3a5f;
            outline: none; transition: border 0.2s;
        }
        .filter select:focus, .filter input:focus { border-color: #16a34a; }
        .filter button {
            padding: 9px 26px;
            background: linear-gradient(135deg, #14532d, #16a34a);
            color: #fff; border: none; border-radius: 8px;
            font-size: 14px; font-weight: 600; cursor: pointer;
            box-shadow: 0 4px 12px rgba(20,83,45,0.25);
        }
        .filter button:hover { filter: brightness(1.1); }
        .filter a.reset {
            padding: 9px 16px; color: #16a34a; font-size: 13px; font-weight: 600;
            text-decoration: none; border: 1px solid #d3dce8; border-radius: 8px;
        }

        .summary {
            display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 26px;
        }
        .summary-item {
            background: #fff; border-radius: 14px; padding: 18px 22px; text-align: center;
            box-shadow: 0 4px 14px rgba(30,58,95,0.08);
            border: 1px solid #e6ecf3; position: relative; overflow: hidden;
        }
        .summary-item::before { content: ''; position: absolute; left: 0; top: 0; bottom: 0; width: 5px; }
        .summary-item.in::before { background: #10b981; }
        .summary-item.out::before { background: #f97316; }
        .summary-item.inside::before { background: #3b82f6; }
        .summary-item.total::before { background: #8b5cf6; }
        .summary-item .label {
            font-size: 11px; text-transform: uppercase; letter-spacing: 1px;
            color: #8aa0b8; font-weight: 700; margin-bottom: 6px;
        }
        .summary-item .value { font-size: 30px; font-weight: 800; color: #1e3a5f; }
        .summary-item .value small { font-size: 16px; font-weight: 600; color: #6b86a2; }

        .day-card {
            background: #fff; border-radius: 16px;
            box-shadow: 0 6px 22px rgba(30,58,95,0.1);
            border: 1px solid #e6ecf3; margin-bottom: 26px; overflow: hidden;
        }
        .day-head {
            display: flex; justify-content: space-between; align-items: center;
            padding: 16px 24px; background: linear-gradient(135deg, #14532d, #16a34a);
            color: #fff; flex-wrap: wrap; gap: 10px;
        }
        .day-head h2 {
            font-size: 16px; letter-spacing: 1px; text-transform: uppercase;
            display: flex; align-items: center; gap: 12px;
        }
        .day-head h2 .ic {
            width: 36px; height: 36px; border-radius: 9px;
            background: rgba(255,255,255,0.2);
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 18px;
        }
        .day-head .quick { display: flex; gap: 8px; flex-wrap: wrap; }
        .day-head .q-chip {
            padding: 5px 14px; background: rgba(255,255,255,0.18);
            border-radius: 18px; font-size: 12px; font-weight: 700;
        }
        .day-body { padding: 18px 24px; overflow-x: auto; }
        table.data {
            width: 100%; border-collapse: collapse; min-width: 950px;
        }
        table.data thead th {
            background: #ecfdf5; color: #14532d;
            padding: 10px 12px; font-size: 11px;
            text-transform: uppercase; letter-spacing: 1px; text-align: left;
            border-bottom: 2px solid #bbf7d0;
        }
        table.data tbody td {
            padding: 9px 12px; border-bottom: 1px solid #ecfdf5; font-size: 13px;
            vertical-align: top;
        }
        table.data tbody tr:nth-child(even) { background: #fafcff; }
        table.data tbody tr:hover { background: #f0fdf4; }
        .badge {
            display: inline-block; padding: 3px 12px; border-radius: 14px;
            font-size: 11px; font-weight: 700; white-space: nowrap;
        }
        .st-Menunggu { background: #fef3c7; color: #b45309; }
        .st-Masuk { background: #dbeafe; color: #1d4ed8; }
        .st-Menginap { background: #ede9fe; color: #6d28d9; }
        .st-Keluar { background: #bbf7d0; color: #166534; }
        .st-Selesai { background: #e2e8f0; color: #475569; }
        .badge-kategori { background: #e0f2fe; color: #0369a1; }
        .badge-kamar { background: #d1fae5; color: #0f9968; }
        .time-chip {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: 700;
        }
        .time-in { background: #dcfce7; color: #166534; }
        .time-out { background: #ffedd5; color: #c2410c; }
        .na { color: #a5b4cc; font-size: 12px; }

        .empty-state {
            text-align: center; padding: 60px 20px; color: #8aa0b8;
            background: #fff; border: 1px dashed #d3dce8; border-radius: 16px;
        }
        .empty-state .big { font-size: 60px; margin-bottom: 12px; }

        .footer {
            margin-top: 26px; display: flex; justify-content: space-between;
            color: #8aa0b8; font-size: 12px; padding: 14px 4px;
        }
        .btn-print {
            display: block; margin: 0 auto 20px; padding: 12px 34px;
            background: linear-gradient(135deg, #14532d, #16a34a);
            color: #fff; border: none; border-radius: 10px;
            font-size: 15px; font-weight: 700; cursor: pointer;
            box-shadow: 0 6px 16px rgba(20,83,45,0.3);
        }
        .btn-print:hover { filter: brightness(1.1); }

        @media print {
            body { background: #fff; padding: 10px; }
            .filter, .btn-print { display: none !important; }
            .header, .day-card, .summary-item { box-shadow: none; }
            .page { max-width: 100%; }
            .day-card { break-inside: auto; }
            .day-head { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            table.data thead th { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .day-body { overflow: visible; }
            @page { margin: 0.4in; size: landscape; }
        }
    </style>
</head>
<body>
    <div class="page">

        <div class="header">
            <h1>{{ config('app.name') }}</h1>
            <p class="sub">Laporan Masuk Keluar Tamu</p>
            <div class="badge-wrapper">
                <span class="row-label">BUKU TAMU MASUK - KELUAR</span>
                <span class="periode-range">{{ \Carbon\Carbon::parse($dari)->translatedFormat('d M Y') }} s/d {{ \Carbon\Carbon::parse($sampai)->translatedFormat('d M Y') }}</span>
            </div>
        </div>

        <form method="get" action="{{ route('laporan-masuk-keluar-tamu') }}" class="filter">
            <div>
                <label>Dari Tanggal</label>
                <input type="date" name="dari" value="{{ $dari }}">
            </div>
            <div>
                <label>Sampai Tanggal</label>
                <input type="date" name="sampai" value="{{ $sampai }}">
            </div>
            <div>
                <label>Kategori Tamu</label>
                <select name="kategori">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoriList as $k)
                        <option value="{{ $k->id }}" {{ $kategori == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label>Status</label>
                <select name="status">
                    <option value="">Semua Status</option>
                    @foreach($statusOptions as $sO)
                        <option value="{{ $sO }}" {{ $status == $sO ? 'selected' : '' }}>{{ $sO }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <button type="submit">Tampilkan</button>
            </div>
            <div>
                <a class="reset" href="{{ route('laporan-masuk-keluar-tamu') }}">Reset</a>
            </div>
        </form>

        <div class="summary">
            <div class="summary-item total">
                <div class="label">Total Kunjungan</div>
                <div class="value">{{ $totalKunjungan }}</div>
            </div>
            <div class="summary-item in">
                <div class="label">Tamu Masuk</div>
                <div class="value">{{ $totalMasuk }}</div>
            </div>
            <div class="summary-item out">
                <div class="label">Tamu Keluar</div>
                <div class="value">{{ $totalKeluar }}</div>
            </div>
            <div class="summary-item inside">
                <div class="label">Masih Di Pondok</div>
                <div class="value">{{ $totalDalam }}</div>
            </div>
        </div>

        @if($tamus->isNotEmpty())

            @foreach($perTanggal as $tgl => $list)
                @php
                    $dateObj = $tgl !== 'Tanpa Tanggal' ? \Carbon\Carbon::parse($tgl) : null;
                    $masukHari = $list->whereIn('status_kunjungan', ['Masuk', 'Menginap', 'Keluar', 'Selesai'])->count();
                    $keluarHari = $list->whereIn('status_kunjungan', ['Keluar', 'Selesai'])->count();
                @endphp
                <div class="day-card">
                    <div class="day-head">
                        <h2>
                            <span class="ic">📅</span>
                            {{ $dateObj ? $dateObj->translatedFormat('l, d M Y') : 'Tanpa Tanggal' }}
                        </h2>
                        <div class="quick">
                            <span class="q-chip">Masuk: {{ $masukHari }}</span>
                            <span class="q-chip">Keluar: {{ $keluarHari }}</span>
                            <span class="q-chip">Total: {{ $list->count() }}</span>
                        </div>
                    </div>
                    <div class="day-body">
                        <table class="data">
                            <thead>
                                <tr>
                                    <th style="width:40px;">No</th>
                                    <th>Nama Tamu</th>
                                    <th>JK</th>
                                    <th>Asal</th>
                                    <th>Keperluan / Bertemu</th>
                                    <th>Waktu Masuk</th>
                                    <th>Kamar</th>
                                    <th>Waktu Keluar</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($list as $i => $t)
                                    <tr>
                                        <td>{{ $i + 1 }}</td>
                                        <td>
                                            <strong>{{ $t->nama_tamu }}</strong>
                                            @if($t->kategoriTamu)
                                                <br><span class="badge badge-kategori">{{ $t->kategoriTamu->nama }}</span>
                                            @endif
                                        </td>
                                        <td>{{ $t->jenis_kelamin ? $t->jenis_kelamin : '<span class="na">-</span>' }}</td>
                                        <td>{{ $t->asal ?: '-' }}</td>
                                        <td>
                                            @if($t->keperluan || $t->bertemu_dengan)
                                                <span style="color:#475569;">
                                                    {{ $t->keperluan }}
                                                    @if($t->bertemu_dengan)
                                                        <br><em style="color:#8aa0b8;">bertemu: {{ $t->bertemu_dengan }}</em>
                                                    @endif
                                                </span>
                                            @else
                                                <span class="na">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="time-chip time-in">🕐 {{ $t->tanggal_kunjungan?->format('d/m/Y') }} {{ $t->jam_masuk ? \Carbon\Carbon::parse($t->jam_masuk)->format('H:i') : '' }}</span>
                                        </td>
                                        <td>
                                            @if($t->kamar)
                                                <span class="badge badge-kamar">🏠 {{ $t->kamar->nama_kamar }}</span>
                                            @elseif($t->kamar_tamu)
                                                <span class="badge badge-kamar">🏠 {{ $t->kamar_tamu }}</span>
                                            @else
                                                <span class="na">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if(in_array($t->status_kunjungan, ['Keluar', 'Selesai']) && $t->jam_keluar)
                                                <span class="time-chip time-out">🚪 {{ \Carbon\Carbon::parse($t->jam_keluar)->format('H:i') }}</span>
                                            @else
                                                <span class="na">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge st-{{ $t->status_kunjungan }}">{{ $t->status_kunjungan }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endforeach

        @else
            <div class="empty-state">
                <div class="big">👋</div>
                <p>Belum ada data tamu masuk / keluar pada periode yang dipilih.</p>
            </div>
        @endif

        <div class="footer">
            <span>Dicetak pada: {{ now()->format('d M Y H:i') }}</span>
            <span>Total Kunjungan: {{ $totalKunjungan }}</span>
        </div>
    </div>

    <button class="btn-print" onclick="window.print()">Cetak Laporan</button>
</body>
</html>