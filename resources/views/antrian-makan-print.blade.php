<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Makan</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #1e3a5f;
        }
        .header h1 { font-size: 22px; color: #1e3a5f; }
        .header p { font-size: 13px; color: #666; margin-top: 4px; }

        .rekap {
            display: flex;
            gap: 10px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }
        .rekap-item {
            flex: 1;
            min-width: 120px;
            text-align: center;
            padding: 15px;
            border-radius: 8px;
            color: #fff;
        }
        .rekap-item .jumlah { font-size: 36px; font-weight: 800; }
        .rekap-item .label { font-size: 13px; opacity: 0.9; }
        .rekap-item.santri { background: #0ea5e9; }
        .rekap-item.pengurus { background: #f59e0b; }
        .rekap-item.tamu_umum { background: #22c55e; }
        .rekap-item.tamu_vvip { background: #ef4444; }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            padding: 8px 10px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
            font-size: 13px;
        }
        th { background: #f3f4f6; font-weight: 600; color: #374151; }
        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 3px;
            font-size: 11px;
            font-weight: 600;
            color: #fff;
        }
        .badge.santri { background: #0ea5e9; }
        .badge.pengurus { background: #f59e0b; }
        .badge.tamu_umum { background: #22c55e; }
        .badge.tamu_vvip { background: #ef4444; }

        .btn-print {
            display: block;
            margin: 20px auto;
            padding: 10px 30px;
            background: #1e3a5f;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            cursor: pointer;
        }
        .btn-print:hover { background: #2d6a9f; }
        .empty { text-align: center; padding: 40px; color: #999; font-size: 14px; }

        @media print {
            .btn-print { display: none; }
            @page { margin: 0.5in; size: A4; }
        }
    </style>
</head>
<body>
    @php
        $totalSantri = $antrians->where('kategori', 'santri')->count();
        $totalPengurus = $antrians->where('kategori', 'pengurus')->count();
        $totalTamuUmum = $antrians->where('kategori', 'tamu_umum')->count();
        $totalTamuVvip = $antrians->where('kategori', 'tamu_vvip')->count();
    @endphp

    <div class="header">
        <h1>{{ config('app.name') }}</h1>
        <p>Laporan Makan{{ $jadwal ? ' — ' . $jadwal->nama : '' }}</p>
        @if ($jadwal)
            <p>{{ substr($jadwal->jam_mulai, 0, 5) }} - {{ substr($jadwal->jam_selesai, 0, 5) }} | {{ now()->format('d M Y') }}</p>
        @endif
    </div>

    <div class="rekap">
        <div class="rekap-item santri">
            <div class="jumlah">{{ $totalSantri }}</div>
            <div class="label">Santri</div>
        </div>
        <div class="rekap-item pengurus">
            <div class="jumlah">{{ $totalPengurus }}</div>
            <div class="label">Pengurus</div>
        </div>
        <div class="rekap-item tamu_umum">
            <div class="jumlah">{{ $totalTamuUmum }}</div>
            <div class="label">Tamu Umum</div>
        </div>
        <div class="rekap-item tamu_vvip">
            <div class="jumlah">{{ $totalTamuVvip }}</div>
            <div class="label">Tamu VVIP</div>
        </div>
    </div>

    @if ($antrians->isEmpty())
        <div class="empty">Belum ada data makan hari ini</div>
    @else
        <table>
            <thead>
                <tr>
                    <th>Jam</th>
                    <th>Nama</th>
                    <th>Kategori</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($antrians as $a)
                    <tr>
                        <td>{{ $a->scanned_at ? $a->scanned_at->format('H:i') : '-' }}</td>
                        <td>{{ $a->nama ?: ($a->santri?->nama ?? $a->tamu?->nama_tamu ?? '-') }}</td>
                        <td><span class="badge {{ $a->kategori }}">{{ ucwords(str_replace('_', ' ', $a->kategori)) }}</span></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <button class="btn-print" onclick="window.print()">Cetak</button>
</body>
</html>
