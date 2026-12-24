<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Checklist Kebersihan Per Bidang</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f2f5f9;
            color: #333;
            padding: 30px;
        }
        .page { max-width: 1400px; margin: 0 auto; }

        /* ============ HEADER ============ */
        .header {
            background: linear-gradient(135deg, #1e3a5f 0%, #2d6a9f 100%);
            border-radius: 16px;
            padding: 28px 36px;
            color: #fff;
            margin-bottom: 24px;
            box-shadow: 0 10px 30px rgba(30, 58, 95, 0.25);
            position: relative;
            overflow: hidden;
        }
        .header::after {
            content: '';
            position: absolute;
            right: -60px;
            top: -60px;
            width: 220px;
            height: 220px;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 50%;
        }
        .header h1 {
            font-size: 26px;
            letter-spacing: 3px;
            text-transform: uppercase;
            margin-bottom: 4px;
        }
        .header .sub {
            font-size: 13px;
            color: rgba(255, 255, 255, 0.85);
            letter-spacing: 2px;
        }
        .header .badge-wrapper {
            margin-top: 14px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            align-items: center;
        }
        .header .row-label {
            display: inline-block;
            padding: 6px 18px;
            background: rgba(255, 255, 255, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.4);
            border-radius: 14px;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 1px;
        }
        .header .periode-range {
            font-size: 13px;
            color: rgba(255, 255, 255, 0.9);
        }

        /* ============ FILTER ============ */
        .filter {
            background: #fff;
            border-radius: 14px;
            padding: 16px 22px;
            margin-bottom: 22px;
            display: flex;
            align-items: flex-end;
            gap: 14px;
            flex-wrap: wrap;
            box-shadow: 0 4px 14px rgba(30, 58, 95, 0.08);
            border: 1px solid #e6ecf3;
        }
        .filter label {
            display: block;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #8aa0b8;
            font-weight: 700;
            margin-bottom: 6px;
        }
        .filter select, .filter input {
            padding: 9px 14px;
            border: 1px solid #d3dce8;
            border-radius: 8px;
            font-size: 14px;
            min-width: 190px;
            background: #fafcff;
            color: #1e3a5f;
            outline: none;
            transition: border 0.2s;
        }
        .filter select:focus, .filter input:focus { border-color: #2d6a9f; }
        .filter button {
            padding: 9px 26px;
            background: linear-gradient(135deg, #1e3a5f, #2d6a9f);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(30, 58, 95, 0.25);
        }
        .filter button:hover { filter: brightness(1.1); }

        /* ============ SUMMARY ============ */
        .summary {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 26px;
        }
        .summary-item {
            background: #fff;
            border-radius: 14px;
            padding: 18px 22px;
            text-align: center;
            box-shadow: 0 4px 14px rgba(30, 58, 95, 0.08);
            border: 1px solid #e6ecf3;
            position: relative;
            overflow: hidden;
        }
        .summary-item::before {
            content: '';
            position: absolute;
            left: 0; top: 0; bottom: 0;
            width: 5px;
        }
        .summary-item.s-blue::before { background: #3b82f6; }
        .summary-item.s-green::before { background: #10b981; }
        .summary-item.s-amber::before { background: #f59e0b; }
        .summary-item.s-purple::before { background: #8b5cf6; }
        .summary-item .label {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #8aa0b8;
            font-weight: 700;
            margin-bottom: 6px;
        }
        .summary-item .value {
            font-size: 30px;
            font-weight: 800;
            color: #1e3a5f;
        }
        .summary-item .value small { font-size: 16px; font-weight: 600; color: #6b86a2; }

        /* ============ MATRIX ============ */
        .matrix-card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 6px 22px rgba(30, 58, 95, 0.1);
            border: 1px solid #e6ecf3;
            margin-bottom: 30px;
            overflow: hidden;
        }
        .matrix-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 24px;
            border-bottom: 1px solid #e6ecf3;
            flex-wrap: wrap;
            gap: 10px;
        }
        .matrix-head h2 {
            font-size: 16px;
            color: #1e3a5f;
            letter-spacing: 1px;
            text-transform: uppercase;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .matrix-head h2 .ic {
            width: 34px; height: 34px;
            border-radius: 9px;
            background: linear-gradient(135deg, #1e3a5f, #2d6a9f);
            display: inline-flex; align-items: center; justify-content: center;
            color: #fff; font-size: 16px;
        }
        .matrix-wrap { overflow-x: auto; padding: 18px 24px; }
        table.matrix {
            width: 100%;
            border-collapse: separate;
            border-spacing: 8px;
            min-width: 760px;
        }
        table.matrix thead th {
            padding: 10px 8px;
            text-align: center;
            background: #eef4fb;
            color: #1e3a5f;
            border-radius: 10px;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 800;
        }
        table.matrix thead th .date {
            display: block;
            font-size: 10px;
            color: #8aa0b8;
            text-transform: none;
            letter-spacing: 0;
            font-weight: 600;
            margin-top: 3px;
        }
        table.matrix thead th.today {
            background: linear-gradient(135deg, #f59e0b, #fbbf24);
            color: #fff;
        }
        table.matrix thead th.today .date { color: rgba(255, 255, 255, 0.9); }
        table.matrix thead th.row-head {
            text-align: left;
            background: #1e3a5f;
            color: #fff;
            font-size: 12px;
            letter-spacing: 1px;
            min-width: 180px;
        }
        table.matrix tbody td {
            text-align: center;
            vertical-align: top;
            border-radius: 12px;
            padding: 10px;
            min-width: 110px;
        }
        td.cell-empty {
            background: #f7f9fc;
            color: #c1cdea;
            font-size: 22px;
            font-weight: 300;
        }
        td.cell-smile { background: #edf7f2; } /* custom colored below */
        .cell {
            border: 2px solid transparent;
            min-height: 96px;
            transition: transform 0.15s, box-shadow 0.15s;
        }
        .cell:hover { transform: translateY(-2px); box-shadow: 0 8px 18px rgba(30,58,95,0.12); }
        .cell.c-green { background: #e9f9f1; border-color: #a7e3c5; }
        .cell.c-amber { background: #fef6e7; border-color: #f3d9a2; }
        .cell.c-red { background: #fdeded; border-color: #f2bcbc; }
        .cell .cell-score {
            font-size: 22px;
            font-weight: 800;
            line-height: 1.1;
        }
        .cell.c-green .cell-score { color: #0f9968; }
        .cell.c-amber .cell-score { color: #b8860b; }
        .cell.c-red .cell-score { color: #d14343; }
        .cell .cell-detail {
            font-size: 11px;
            color: #6b86a8;
            margin-top: 2px;
        }
        .cell .cell-coord {
            font-size: 11px;
            font-weight: 700;
            color: #1e3a5f;
            margin-top: 4px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .cell .cell-foto {
            margin-top: 6px;
        }
        .cell .cell-foto img {
            width: 58px;
            height: 44px;
            object-fit: cover;
            border-radius: 6px;
            border: 2px solid #fff;
            box-shadow: 0 2px 6px rgba(30,58,95,0.2);
        }
        td.cell-total {
            background: #f0f5fb;
            text-align: center;
        }
        td.cell-total .avg {
            font-size: 20px;
            font-weight: 800;
            color: #1e3a5f;
        }
        td.cell-total .avg-label {
            font-size: 10px;
            color: #8aa0b8;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        tbody tr.rowsum td {
            border-bottom: none;
        }
        td.bidang-name {
            background: #fff;
            text-align: left;
            padding: 12px 14px;
            border: 1px solid #e6ecf3;
            border-radius: 12px;
            min-width: 180px;
        }
        td.bidang-name .bd {
            font-size: 14px;
            font-weight: 800;
            color: #1e3a5f;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        td.bidang-name .bd-sub {
            font-size: 11px;
            color: #8aa0b8;
            margin-top: 3px;
        }

        /* ============ DETAIL ============ */
        .detail {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 6px 22px rgba(30, 58, 95, 0.1);
            border: 1px solid #e6ecf3;
            margin-bottom: 30px;
            overflow: hidden;
        }
        .detail-head {
            padding: 18px 24px;
            border-bottom: 1px solid #e6ecf3;
        }
        .detail-head h2 {
            font-size: 16px;
            color: #1e3a5f;
            letter-spacing: 1px;
            text-transform: uppercase;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .detail-head h2 .ic {
            width: 34px; height: 34px;
            border-radius: 9px;
            background: linear-gradient(135deg, #10b981, #34d399);
            display: inline-flex; align-items: center; justify-content: center;
            color: #fff; font-size: 16px;
        }
        .detail-body { padding: 20px 24px; }
        .checklist-item {
            border: 1px solid #e6ecf3;
            border-radius: 14px;
            margin-bottom: 18px;
            overflow: hidden;
            break-inside: avoid;
        }
        .checklist-item .item-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 14px 18px;
            background: #f7fafd;
            border-bottom: 1px solid #e6ecf3;
            flex-wrap: wrap;
            gap: 8px;
        }
        .item-head .d-lf {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }
        .day-chip {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: linear-gradient(135deg, #1e3a5f, #2d6a9f);
            color: #fff;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 700;
        }
        .day-chip .sub {
            font-size: 11px;
            font-weight: 400;
            opacity: 0.85;
        }
        .it-coord {
            font-size: 13px;
            color: #4b6584;
        }
        .it-coord b { color: #1e3a5f; }
        .score-pill {
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 800;
        }
        .score-pill.g { background: #d1fae5; color: #0f9968; }
        .score-pill.a { background: #fef3c7; color: #b8860b; }
        .score-pill.r { background: #fee2e2; color: #d14343; }
        .item-body { padding: 16px 18px; }
        .foto-box { text-align: center; margin-bottom: 14px; }
        .foto-box img {
            max-width: 100%;
            max-height: 260px;
            border-radius: 12px;
            border: 1px solid #e6ecf3;
            box-shadow: 0 4px 14px rgba(30,58,95,0.15);
        }
        .foto-placeholder {
            padding: 26px;
            background: #f7f9fc;
            border-radius: 10px;
            color: #c1cdea;
            font-size: 12px;
            text-align: center;
            border: 1px dashed #d3dce8;
        }
        table.items {
            width: 100%;
            border-collapse: collapse;
        }
        table.items thead th {
            background: #eef4f9;
            color: #1e3a5f;
            padding: 8px 12px;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            text-align: left;
            border-bottom: 2px solid #dce6f0;
        }
        table.items tbody td {
            padding: 8px 12px;
            border-bottom: 1px solid #eef4f9;
            font-size: 13px;
        }
        table.items tbody tr:nth-child(even) { background: #fafcff; }
        .badge {
            display: inline-block;
            padding: 3px 12px;
            border-radius: 14px;
            font-size: 11px;
            font-weight: 700;
        }
        .badge-bersih { background: #d1fae5; color: #0f9968; }
        .badge-belum { background: #fee2e2; color: #d14343; }
        .item-note {
            margin-top: 10px;
            font-size: 12px;
            font-style: italic;
            color: #6b86a8;
            background: #f7fafd;
            padding: 8px 12px;
            border-radius: 8px;
            border-left: 3px solid #f59e0b;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #8aa0b8;
            background: #fff;
            border: 1px dashed #d3dce8;
            border-radius: 16px;
        }
        .empty-state .big { font-size: 60px; margin-bottom: 12px; }
        .empty-state p { font-size: 15px; }

        .footer {
            margin-top: 26px;
            display: flex;
            justify-content: space-between;
            color: #8aa0b8;
            font-size: 12px;
            padding: 14px 4px;
        }
        .btn-print {
            display: block;
            margin: 0 auto 20px;
            padding: 12px 34px;
            background: linear-gradient(135deg, #1e3a5f, #2d6a9f);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 6px 16px rgba(30,58,95,0.3);
        }
        .btn-print:hover { filter: brightness(1.1); }

        /* legend */
        .legend {
            display: flex;
            gap: 18px;
            flex-wrap: wrap;
            padding: 14px 24px;
            border-top: 1px solid #e6ecf3;
            font-size: 12px;
            color: #6b86a8;
        }
        .legend .lg {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .legend .dot {
            width: 12px;
            height: 12px;
            border-radius: 4px;
        }
        .dot.g { background: #34d399; }
        .dot.a { background: #fbbf24; }
        .dot.r { background: #f87171; }
        .dot.e { background: #e6ecf3; }

        @media print {
            body { background: #fff; padding: 10px; }
            .filter, .btn-print { display: none !important; }
            .header, .matrix-card, .detail, .summary-item { box-shadow: none; }
            .page { max-width: 100%; }
            tbody td.cell-empty { background: #f7f9fc !important; }
            table.matrix, td.cell { break-inside: avoid; }
            .checklist-item { break-inside: avoid; }
            .matrix-wrap { overflow: visible; }
            @page { margin: 0.4in; size: landscape; }
        }
    </style>
</head>
<body>
    <div class="page">

        <div class="header">
            <h1>{{ config('app.name') }}</h1>
            <p class="sub">Laporan Checklist Kebersihan Per Bidang</p>
            <div class="badge-wrapper">
                <span class="row-label">{{ strtoupper($periodeLabel) }}</span>
                <span class="periode">{{ $start->format('d M Y') }} s/d {{ $end->format('d M Y') }}</span>
            </div>
        </div>

        <form method="get" action="{{ route('laporan-kebersihan') }}" class="filter">
            <div>
                <label>Periode</label>
                <select name="periode" onchange="this.form.submit()">
                    <option value="harian" {{ $periode == 'harian' ? 'selected' : '' }}>Harian</option>
                    <option value="mingguan" {{ $periode == 'mingguan' ? 'selected' : '' }}>Mingguan</option>
                    <option value="bulanan" {{ $periode == 'bulanan' ? 'selected' : '' }}>Bulanan</option>
                </select>
            </div>
            <div>
                <label>Tanggal / Pekan / Bulan</label>
                <input type="date" name="tanggal" value="{{ $tanggal }}">
            </div>
            <div>
                <label>Bidang (Kelompok)</label>
                <select name="kelompok">
                    <option value="">Semua Bidang</option>
                    @foreach($kelompokList as $kg)
                        <option value="{{ $kg->id }}" {{ $kelompok == $kg->id ? 'selected' : '' }}>{{ $kg->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <button type="submit">Tampilkan</button>
            </div>
        </form>

        <div class="summary">
            <div class="summary-item s-blue">
                <div class="label">Bidang / Kelompok</div>
                <div class="value">{{ $totalBidang }}</div>
            </div>
            <div class="summary-item s-green">
                <div class="label">Total Checklist</div>
                <div class="value">{{ $totalChecklist }}</div>
            </div>
            <div class="summary-item s-amber">
                <div class="label">Item Bersih</div>
                <div class="value">{{ $totalBersih }} <small>/ {{ $totalItem }}</small></div>
            </div>
            <div class="summary-item s-purple">
                <div class="label">Rata-rata Kebersihan</div>
                <div class="value">{{ $persentase }}%</div>
            </div>
        </div>

        @if($perBidang->isNotEmpty())

            @php
                $today = now()->format('Y-m-d');
            @endphp

            <div class="matrix-card">
                <div class="matrix-head">
                    <h2><span class="ic">📋</span> Matriks Kebersihan Per Hari</h2>
                </div>
                <div class="matrix-wrap">
                    <table class="matrix">
                        <thead>
                            <tr>
                                <th class="row-head">BIDANG / KELOMPOK</th>
                                @foreach($days as $day)
<th class="{{ $day['date'] == $today ? 'today' : '' }}">
                                    {{ $day['wd'] }}
                                    <span class="date">{{ $day['label'] }}</span>
                                </th>
                                @endforeach
                                <th class="row-head">RATA-RATA</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($perBidang as $kelompokId => $list)
                                @php
                                    $bdg = $list->first()->kelompok;
                                    $sum = $bidangSummary[$kelompokId] ?? ['bersih' => 0, 'item' => 0, 'pct' => 0];
                                @endphp
                                <tr>
                                    <td class="bidang-name">
                                        <div class="bd">{{ $bdg->nama }}</div>
                                        <div class="bd-sub">{{ $list->count() }} checklist · {{ $sum['pct'] }}%</div>
                                    </td>
                                    @foreach($days as $day)
                                        @php
                                            $c = $matrix[$kelompokId][$day['date']] ?? null;
                                        @endphp
                                        @if($c)
                                            @php
                                                $bersih = $c->items->where('is_checked', true)->count();
                                                $total = $c->items->count();
                                                $pct = $total > 0 ? round(($bersih / $total) * 100) : 0;
                                                $cls = $pct >= 75 ? 'c-green' : ($pct >= 50 ? 'c-amber' : 'c-red');
                                                $foto = $c->foto ? asset('storage/' . $c->foto) : null;
                                            @endphp
                                            <td class="cell {{ $cls }}">
                                                <div class="cell-score">{{ $pct }}%</div>
                                                <div class="cell-detail">{{ $bersih }}/{{ $total }} item</div>
                                                @if($foto)
                                                    <div class="cell-foto"><img src="{{ $foto }}" alt="foto"></div>
                                                @endif
                                                <div class="cell-coord">{{ $c->koordinator }}</div>
                                            </td>
                                        @else
                                            <td class="cell-empty">—</td>
                                        @endif
                                    @endforeach
                                    <td class="cell-total">
                                        <div class="avg">{{ $sum['pct'] }}%</div>
                                        <div class="avg-label">{{ $sum['bersih'] }}/{{ $sum['item'] }}</div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="legend">
                    <span class="lg"><span class="dot g"></span> ≥ 75% (Bersih)</span>
                    <span class="lg"><span class="dot a"></span> 50 – 74% (Sedang)</span>
                    <span class="lg"><span class="dot r"></span> &lt; 50% (Kurang)</span>
                    <span class="lg"><span class="dot e"></span> Tidak ada checklist</span>
                </div>
            </div>

            <div class="detail">
                <div class="detail-head">
                    <h2><span class="ic">✓</span> Rincian Checklist Per Bidang</h2>
                </div>
                <div class="detail-body">
                    @foreach($perBidang as $kelompokId => $list)
                        @php $bdg = $list->first()->kelompok; @endphp
                        <div style="margin-bottom: 22px;">
                            <div style="display:flex;align-items:center;gap:10px;margin-bottom:14px;">
                                <span style="width:10px;height:10px;border-radius:50%;background:#1e3a5f;"></span>
                                <h3 style="font-size:15px;color:#1e3a5f;text-transform:uppercase;letter-spacing:1px;">{{ $bdg->nama }}</h3>
                            </div>

                            @foreach($list as $checklist)
                                @php
                                    $itemBersih = $checklist->items->where('is_checked', true)->count();
                                    $itemTotal = $checklist->items->count();
                                    $itemPct = $itemTotal > 0 ? round(($itemBersih / $itemTotal) * 100, 1) : 0;
                                    $pCls = $itemPct >= 75 ? 'g' : ($itemPct >= 50 ? 'a' : 'r');
                                    $foto = $checklist->foto ? asset('storage/' . $checklist->foto) : null;
                                @endphp
                                <div class="checklist-item">
                                    <div class="item-head">
                                        <div class="d-lf">
                                            <span class="day-chip">
                                                {{ $checklist->tanggal->translatedFormat('l') }}
                                                <span class="sub">{{ $checklist->tanggal->format('d M Y') }} · {{ ucfirst($checklist->periode) }}</span>
                                            </span>
                                            <span class="it-coord"><span style="color:#8aa0b8;">Koordinator:</span> <b>{{ $checklist->koordinator }}</b></span>
                                        </div>
                                        <span class="score-pill {{ $pCls }}">{{ $itemBersih }}/{{ $itemTotal }} ({{ $itemPct }}%)</span>
                                    </div>
                                    <div class="item-body">
                                        @if($foto)
                                            <div class="foto-box"><img src="{{ $foto }}" alt="Foto {{ $checklist->koordinator }}"></div>
                                        @else
                                            <div class="foto-placeholder">Tidak ada foto diunggah</div>
                                        @endif

                                        <table class="items">
                                            <thead>
                                                <tr>
                                                    <th>Fasilitas</th>
                                                    <th>Item</th>
                                                    <th style="text-align:center;">Status</th>
                                                    <th>Catatan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($checklist->items as $item)
                                                    <tr>
                                                        <td>{{ $item->item?->fasilitas?->nama_fasilitas ?? '-' }}</td>
                                                        <td>{{ $item->item?->nama_item ?? '-' }}</td>
                                                        <td style="text-align:center;">
                                                            @if($item->is_checked)
                                                                <span class="badge badge-bersih">✔ Bersih</span>
                                                            @else
                                                                <span class="badge badge-belum">✘ Belum</span>
                                                            @endif
                                                        </td>
                                                        <td>{{ $item->catatan }}</td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="4" style="padding:14px;text-align:center;color:#999;">Tidak ada item pengecekan</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>

                                        @if($checklist->catatan)
                                            <div class="item-note">Catatan: {{ $checklist->catatan }}</div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>

        @else
            <div class="empty-state">
                <div class="big">🗂</div>
                <p>Tidak ada data checklist kebersihan pada {{ $periodeLabel }} yang dipilih.</p>
            </div>
        @endif

        <div class="footer">
            <span>Dicetak pada: {{ now()->format('d M Y H:i') }}</span>
            <span>Total Data: {{ $totalChecklist }} checklist</span>
        </div>
    </div>

    <button class="btn-print" onclick="window.print()">Cetak Laporan</button>
</body>
</html>