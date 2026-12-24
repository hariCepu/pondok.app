<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Data Santri</title>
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
            font-size: 14px; min-width: 190px; background: #fafcff; color: #1e3a5f;
            outline: none; transition: border 0.2s;
        }
        .filter select:focus, .filter input:focus { border-color: #2d6a9f; }
        .filter button {
            padding: 9px 26px;
            background: linear-gradient(135deg, #1e3a5f, #2d6a9f);
            color: #fff; border: none; border-radius: 8px;
            font-size: 14px; font-weight: 600; cursor: pointer;
            box-shadow: 0 4px 12px rgba(30,58,95,0.25);
        }
        .filter button:hover { filter: brightness(1.1); }
        .filter a.reset {
            padding: 9px 16px; color: #2d6a9f; font-size: 13px; font-weight: 600;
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
        .summary-item.s-blue::before { background: #3b82f6; }
        .summary-item.s-green::before { background: #10b981; }
        .summary-item.s-amber::before { background: #f59e0b; }
        .summary-item.s-purple::before { background: #8b5cf6; }
        .summary-item .label {
            font-size: 11px; text-transform: uppercase; letter-spacing: 1px;
            color: #8aa0b8; font-weight: 700; margin-bottom: 6px;
        }
        .summary-item .value { font-size: 30px; font-weight: 800; color: #1e3a5f; }
        .summary-item .value small { font-size: 16px; font-weight: 600; color: #6b86a2; }

        .kamar-card {
            background: #fff; border-radius: 16px;
            box-shadow: 0 6px 22px rgba(30,58,95,0.1);
            border: 1px solid #e6ecf3; margin-bottom: 26px; overflow: hidden;
        }
        .kamar-head {
            display: flex; justify-content: space-between; align-items: center;
            padding: 16px 24px; background: linear-gradient(135deg, #1e3a5f, #2d6a9f);
            color: #fff; flex-wrap: wrap; gap: 10px;
        }
        .kamar-head h2 {
            font-size: 16px; letter-spacing: 1px; text-transform: uppercase;
            display: flex; align-items: center; gap: 12px;
        }
        .kamar-head h2 .ic {
            width: 36px; height: 36px; border-radius: 9px;
            background: rgba(255,255,255,0.2);
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 18px;
        }
        .kamar-head .count {
            padding: 6px 16px; background: rgba(255,255,255,0.18);
            border-radius: 20px; font-size: 13px; font-weight: 700;
        }
        .kamar-body { padding: 18px 24px; overflow-x: auto; }
        table.data {
            width: 100%; border-collapse: collapse; min-width: 900px;
        }
        table.data thead th {
            background: #eef4f9; color: #1e3a5f;
            padding: 10px 12px; font-size: 11px;
            text-transform: uppercase; letter-spacing: 1px; text-align: left;
            border-bottom: 2px solid #dce6f0;
        }
        table.data tbody td {
            padding: 9px 12px; border-bottom: 1px solid #eef4f9; font-size: 13px;
            vertical-align: middle;
        }
        table.data tbody tr:nth-child(even) { background: #fafcff; }
        table.data tbody tr:hover { background: #eef4fb; }
        .avatar {
            width: 38px; height: 38px; border-radius: 50%;
            object-fit: cover; border: 2px solid #fff;
            box-shadow: 0 2px 6px rgba(30,58,95,0.2);
            display: inline-block;
        }
        .avatar-init {
            width: 38px; height: 38px; border-radius: 50%;
            display: inline-flex; align-items: center; justify-content: center;
            background: linear-gradient(135deg, #2d6a9f, #3b82f6);
            color: #fff; font-weight: 800; font-size: 15px;
        }
        .badge {
            display: inline-block; padding: 3px 12px; border-radius: 14px;
            font-size: 11px; font-weight: 700;
        }
        .badge-status { background: #dbeafe; color: #1e40af; }
        .badge-pelajar { background: #ede9fe; color: #6d28d9; }
        .badge-kamar { background: #d1fae5; color: #0f9968; }
        .badge-nonaktif { background: #fee2e2; color: #d14343; }

        .empty-state {
            text-align: center; padding: 60px 20px; color: #8aa0b8;
            background: #fff; border: 1px dashed #d3dce8; border-radius: 16px;
        }
        .empty-state .big { font-size: 60px; margin-bottom: 12px; }
        .empty-state p { font-size: 15px; }

        .footer {
            margin-top: 26px; display: flex; justify-content: space-between;
            color: #8aa0b8; font-size: 12px; padding: 14px 4px;
        }
        .btn-print {
            display: block; margin: 0 auto 20px; padding: 12px 34px;
            background: linear-gradient(135deg, #1e3a5f, #2d6a9f);
            color: #fff; border: none; border-radius: 10px;
            font-size: 15px; font-weight: 700; cursor: pointer;
            box-shadow: 0 6px 16px rgba(30,58,95,0.3);
        }
        .btn-print:hover { filter: brightness(1.1); }

        @media print {
            body { background: #fff; padding: 10px; }
            .filter, .btn-print { display: none !important; }
            .header, .kamar-card, .summary-item { box-shadow: none; }
            .page { max-width: 100%; }
            .kamar-card { break-inside: auto; }
            .kamar-head { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            table.data thead th { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .kamar-body { overflow: visible; }
            @page { margin: 0.4in; size: landscape; }
        }
    </style>
</head>
<body>
    <div class="page">

        <div class="header">
            <h1>{{ config('app.name') }}</h1>
            <p class="sub">Laporan Data Santri</p>
            <div class="badge-wrapper">
                <span class="row-label">DATA SANTRI</span>
                <span class="periode-range">Per {{ now()->translatedFormat('d F Y') }}</span>
            </div>
        </div>

        <form method="get" action="{{ route('laporan-santri') }}" class="filter">
            <div>
                <label>Kamar / Kelompok</label>
                <select name="kamar">
                    <option value="">Semua Kamar</option>
                    @foreach($kamarList as $k)
                        <option value="{{ $k->id }}" {{ $kamar == $k->id ? 'selected' : '' }}>{{ $k->nama_kamar }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label>Status</label>
                <select name="status">
                    <option value="">Semua Status</option>
                    @foreach($statusList as $s)
                        <option value="{{ $s->id }}" {{ $status == $s->id ? 'selected' : '' }}>{{ $s->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label>Pendidikan</label>
                <select name="pelajar">
                    <option value="">Semua Pendidikan</option>
                    @foreach($pelajarList as $p)
                        <option value="{{ $p->id }}" {{ $pelajar == $p->id ? 'selected' : '' }}>{{ $p->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <button type="submit">Tampilkan</button>
            </div>
            <div>
                <a class="reset" href="{{ route('laporan-santri') }}">Reset</a>
            </div>
        </form>

        <div class="summary">
            <div class="summary-item s-blue">
                <div class="label">Total Santri</div>
                <div class="value">{{ $total }}</div>
            </div>
            <div class="summary-item s-green">
                <div class="label">Santri Aktif</div>
                <div class="value">{{ $totalAktif }}</div>
            </div>
            <div class="summary-item s-amber">
                <div class="label">Kamar Terisi</div>
                <div class="value">{{ $jumlahKamar }}</div>
            </div>
            <div class="summary-item s-purple">
                <div class="label">Jenis Pendidikan</div>
                <div class="value">{{ $jumlahPendidikan }}</div>
            </div>
        </div>

        @if($santris->isNotEmpty())

            @foreach($perKamar as $kamarId => $list)
                @php
                    $kd = $list->first()->kamarSantri;
                @endphp
                <div class="kamar-card">
                    <div class="kamar-head">
                        <h2><span class="ic">🏠</span> {{ $kd?->nama_kamar ?? 'KAMAR' }}</h2>
                        <span class="count">{{ $list->count() }} Santri</span>
                    </div>
                    <div class="kamar-body">
                        <table class="data">
                            <thead>
                                <tr>
                                    <th style="width:40px;">No</th>
                                    <th>Foto</th>
                                    <th>NIS</th>
                                    <th>Nama Santri</th>
                                    <th>Pendidikan</th>
                                    <th>Status</th>
                                    <th>Wali</th>
                                    <th>Asal</th>
                                    <th>No HP</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($list as $i => $s)
                                    @php
                                        $initials = collect(explode(' ', trim($s->nama)))->take(2)->map(fn ($w) => mb_substr($w, 0, 1))->join('');
                                        $fotoUrl = $s->foto ? \Illuminate\Support\Facades\Storage::disk('local')->url($s->foto) : null;
                                    @endphp
                                    <tr>
                                        <td>{{ $i + 1 }}</td>
                                        <td>
                                            @if($fotoUrl)
                                                <img class="avatar" src="{{ $fotoUrl }}" alt="foto">
                                            @else
                                                <span class="avatar-init">{{ $initials ?: '?' }}</span>
                                            @endif
                                        </td>
                                        <td><strong>{{ $s->nis }}</strong></td>
                                        <td><strong>{{ $s->nama }}</strong></td>
                                        <td>
                                            @if($s->pelajar)
                                                <span class="badge badge-pelajar">{{ $s->pelajar->nama }}</span>
                                            @else
                                                <span style="color:#999;">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($s->aktif)
                                                <span class="badge badge-status">{{ $s->status?->nama ?? 'Aktif' }}</span>
                                            @else
                                                <span class="badge badge-nonaktif">Non Aktif</span>
                                            @endif
                                        </td>
                                        <td>{{ $s->wali }}</td>
                                        <td>{{ $s->asal }}</td>
                                        <td>{{ $s->nomor_hp ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endforeach

            @if($unassigned->isNotEmpty())
                <div class="kamar-card">
                    <div class="kamar-head" style="background: linear-gradient(135deg, #6b7280, #9ca3af);">
                        <h2><span class="ic">🚪</span> Belum Punya Kamar</h2>
                        <span class="count">{{ $unassigned->count() }} Santri</span>
                    </div>
                    <div class="kamar-body">
                        <table class="data">
                            <thead>
                                <tr>
                                    <th style="width:40px;">No</th>
                                    <th>Foto</th>
                                    <th>NIS</th>
                                    <th>Nama Santri</th>
                                    <th>Pendidikan</th>
                                    <th>Status</th>
                                    <th>Wali</th>
                                    <th>Asal</th>
                                    <th>No HP</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($unassigned as $i => $s)
                                    @php
                                        $initials = collect(explode(' ', trim($s->nama)))->take(2)->map(fn ($w) => mb_substr($w, 0, 1))->join('');
                                        $fotoUrl = $s->foto ? \Illuminate\Support\Facades\Storage::disk('local')->url($s->foto) : null;
                                    @endphp
                                    <tr>
                                        <td>{{ $i + 1 }}</td>
                                        <td>
                                            @if($fotoUrl)
                                                <img class="avatar" src="{{ $fotoUrl }}" alt="foto">
                                            @else
                                                <span class="avatar-init">{{ $initials ?: '?' }}</span>
                                            @endif
                                        </td>
                                        <td><strong>{{ $s->nis }}</strong></td>
                                        <td><strong>{{ $s->nama }}</strong></td>
                                        <td>
                                            @if($s->pelajar)
                                                <span class="badge badge-pelajar">{{ $s->pelajar->nama }}</span>
                                            @else
                                                <span style="color:#999;">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($s->aktif)
                                                <span class="badge badge-status">{{ $s->status?->nama ?? 'Aktif' }}</span>
                                            @else
                                                <span class="badge badge-nonaktif">Non Aktif</span>
                                            @endif
                                        </td>
                                        <td>{{ $s->wali }}</td>
                                        <td>{{ $s->asal }}</td>
                                        <td>{{ $s->nomor_hp ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

        @else
            <div class="empty-state">
                <div class="big">👤</div>
                <p>Tidak ada data santri sesuai filter yang dipilih.</p>
            </div>
        @endif

        <div class="footer">
            <span>Dicetak pada: {{ now()->format('d M Y H:i') }}</span>
            <span>Total Data: {{ $total }} santri</span>
        </div>
    </div>

    <button class="btn-print" onclick="window.print()">Cetak Laporan</button>
</body>
</html>