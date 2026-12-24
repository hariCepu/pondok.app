<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Portal Wali - {{ $anak['nama'] }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f1f5f9; min-height: 100vh; }
        .topbar {
            background: linear-gradient(135deg, #0f172a, #1e293b);
            color: #fff; padding: 14px 24px;
            display: flex; align-items: center; justify-content: space-between;
            flex-wrap: wrap; gap: 10px;
        }
        .topbar a { color: #fff; text-decoration: none; font-size: 13px; }
        .back { opacity: .85; }
        .back:hover { opacity: 1; }
        .topbar form { display: inline; }
        .btn-logout {
            background: rgba(255,255,255,.12); color: #fff;
            border: 1px solid rgba(255,255,255,.2); border-radius: 8px;
            padding: 7px 13px; font-size: 13px; cursor: pointer;
        }
        .btn-logout:hover { background: rgba(255,255,255,.2); }

        .head { max-width: 1000px; margin: 24px auto 0; padding: 0 20px; display: flex; gap: 18px; align-items: center; }
        .avatar { width: 72px; height: 72px; border-radius: 50%; background: #3b82f6; color: #fff;
            display: flex; align-items: center; justify-content: center; font-size: 28px; font-weight: 700;
            overflow: hidden; flex-shrink: 0; }
        .head h2 { font-size: 22px; color: #0f172a; }
        .head .sub { color: #64748b; font-size: 14px; margin-top: 3px; }

        .tabs { max-width: 1000px; margin: 18px auto 0; padding: 0 20px; display: flex; gap: 8px; flex-wrap: wrap; }
        .tabs a {
            padding: 9px 16px; border-radius: 999px; font-size: 14px; text-decoration: none;
            color: #475569; background: #fff; border: 1px solid #e2e8f0; transition: background .15s;
        }
        .tabs a:hover { background: #eef2ff; }
        .tabs a.active { background: #3b82f6; color: #fff; border-color: #3b82f6; }

        .content { max-width: 1000px; margin: 22px auto 60px; padding: 0 20px; }
        .cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 14px; margin-bottom: 24px; }
        .stat { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px; }
        .stat .label { font-size: 12px; color: #64748b; text-transform: uppercase; letter-spacing: .5px; }
        .stat .value { font-size: 26px; font-weight: 700; color: #0f172a; margin-top: 4px; }
        .panel { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 22px; margin-bottom: 20px; }
        .panel h3 { font-size: 16px; color: #0f172a; margin-bottom: 14px; }

        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th, td { text-align: left; padding: 10px 12px; border-bottom: 1px solid #f1f5f9; vertical-align: top; }
        th { color: #64748b; font-weight: 600; font-size: 12px; text-transform: uppercase; letter-spacing: .5px; background: #f8fafc; }

        .pill { display: inline-block; font-size: 11px; border-radius: 999px; padding: 3px 10px; font-weight: 600; }
        .pill.hadir { background: #dcfce7; color: #15803d; }
        .pill.terlambat { background: #fef9c3; color: #a16207; }
        .pill.izin { background: #e0f2fe; color: #0369a1; }
        .pill.sakit { background: #e2e8f0; color: #475569; }
        .pill.tidak_hadir { background: #fee2e2; color: #b91c1c; }
        .pill.menunggu { background: #fef9c3; color: #a16207; }
        .pill.disetujui { background: #dcfce7; color: #15803d; }
        .pill.ditolak { background: #fee2e2; color: #b91c1c; }

        .progress-wrap { margin-bottom: 14px; }
        .progress-bar { height: 10px; background: #e2e8f0; border-radius: 999px; overflow: hidden; margin-top: 6px; }
        .progress-fill { height: 100%; border-radius: 999px; background: #3b82f6; }
        .ringkas { font-size: 14px; margin-top: 6px; }
        .ringkas strong { color: #0f172a; }

        .btn {
            display: inline-block; background: #3b82f6; color: #fff; border: none; border-radius: 9px;
            padding: 11px 18px; font-size: 14px; font-weight: 600; cursor: pointer;
        }
        .btn:hover { background: #2563eb; }
        .field { margin-bottom: 14px; }
        .field label { display: block; font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 6px; }
        .field input, .field select, .field textarea {
            width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 9px; font-size: 14px; font-family: inherit;
        }
        .field textarea { resize: vertical; }
        .alert { border-radius: 10px; padding: 12px 16px; font-size: 14px; margin-bottom: 18px; }
        .alert.success { background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; }
        .empty { color: #94a3b8; font-size: 14px; text-align: center; padding: 24px; }
        .toolbar { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; margin-bottom: 16px; }
        .toolbar select, .toolbar input {
            padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px;
        }
        .status-big { font-size: 15px; font-weight: 700; }
        .link-small { color: #3b82f6; font-size: 13px; text-decoration: none; }
        .link-small:hover { text-decoration: underline; }
        .inline-form { display: inline; }
        .notif-item { border-bottom: 1px solid #f1f5f9; padding: 10px 0; }
        .notif-item:last-child { border-bottom: none; }
        .muted { color: #94a3b8; font-size: 12px; }
    </style>
</head>
<body>
    <div class="topbar">
        <a class="back" href="{{ route('portal.index') }}">&larr; Daftar Anak</a>
        <div>
            <span style="font-size:13px;opacity:.85;">{{ $user->name }}</span>
            <form method="POST" action="{{ route('portal.logout') }}" onsubmit="return confirm('Keluar dari portal?')" style="margin-left:14px;">
                @csrf
                <button type="submit" class="btn-logout">Keluar</button>
            </form>
        </div>
    </div>

    <div class="head">
        <div class="avatar">
            @if ($anak['foto'])
                <img src="{{ $anak['foto'] }}" alt="" style="width:100%;height:100%;object-fit:cover;">
            @else
                {{ strtoupper(mb_substr($anak['nama'], 0, 1)) }}
            @endif
        </div>
        <div>
            <h2>{{ $anak['nama'] }}</h2>
            <div class="sub">
                {{ $anak['nis'] }}
                @if ($anak['kelas']) / {{ $anak['kelas'] }} @endif
                @if ($anak['kamar']) / {{ $anak['kamar'] }} @endif
                @if ($anak['tipe_boarding_label'])
                    <span class="pill hadir" style="margin-left:6px;">{{ $anak['tipe_boarding_label'] }}</span>
                @endif
            </div>
        </div>
    </div>

    <nav class="tabs">
        @php
            $tabs = ['dashboard' => 'Dashboard', 'timeline' => 'Timeline', 'laporan' => 'Kehadiran', 'perkembangan' => 'Perkembangan', 'pengajian' => 'Pengajian', 'pelanggaran' => 'Pelanggaran', 'izin' => 'Izin'];
        @endphp
        @foreach ($tabs as $key => $label)
            <a href="{{ route('portal.anak', array_merge(['santri' => $anak['id']], $key === 'dashboard' ? [] : ['tab' => $key])) }}"
               class="{{ $tab === $key ? 'active' : '' }}">{{ $label }}</a>
        @endforeach
    </nav>

    <div class="content">
        @if (session('success'))
            <div class="alert success">{{ session('success') }}</div>
        @endif

        @if ($tab === 'dashboard' && $dashboard)
            <div class="cards">
                <div class="stat"><div class="label">Total Kegiatan Hari Ini</div><div class="value">{{ $dashboard['kehadiran_hari_ini']['total'] }}</div></div>
                <div class="stat"><div class="label">Hadir</div><div class="value" style="color:#15803d;">{{ $dashboard['kehadiran_hari_ini']['hadir'] }}</div></div>
                <div class="stat"><div class="label">Terlambat</div><div class="value" style="color:#a16207;">{{ $dashboard['kehadiran_hari_ini']['terlambat'] }}</div></div>
                <div class="stat"><div class="label">% Kehadiran</div><div class="value">{{ $dashboard['kehadiran_hari_ini']['persentase_kehadiran'] }}%</div></div>
            </div>

            <div class="panel">
                <h3>Timeline Hari Ini</h3>
                @forelse ($dashboard['timeline_hari_ini'] as $t)
                    <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 0;border-bottom:1px solid #f1f5f9;">
                        <div>
                            <strong>{{ $t['jam_mulai'] ?: $t['jam_presensi'] ?: '-' }}</strong> &nbsp; {{ $t['kegiatan'] }}
                            <div class="muted">{{ $t['kategori'] }}</div>
                        </div>
                        <span class="pill {{ $t['status'] }}">{{ $t['status_label'] }}</span>
                    </div>
                @empty
                    <div class="empty">Belum ada kegiatan tercatat hari ini.</div>
                @endforelse
            </div>

            <div class="panel">
                <h3>Notifikasi Terbaru</h3>
                @forelse ($dashboard['notifikasi'] as $n)
                    <div class="notif-item">
                        <strong>{{ $n['judul'] }}</strong>
                        <div class="muted">{{ \Illuminate\Support\Carbon::parse($n['created_at'])->diffForHumans() }}</div>
                        <div style="font-size:13px;">{{ $n['pesan'] }}</div>
                    </div>
                @empty
                    <div class="empty">Tidak ada notifikasi.</div>
                @endforelse
            </div>

        @elseif ($tab === 'timeline')
            <div class="panel">
                <form method="GET" action="{{ route('portal.anak', $anak['id']) }}" class="toolbar">
                    <input type="hidden" name="tab" value="timeline">
                    <label style="font-size:13px;">Tanggal</label>
                    <input type="date" name="tanggal" value="{{ $tanggal ?? now()->toDateString() }}">
                    <button class="btn" style="padding:8px 14px;">Tampilkan</button>
                </form>
                @forelse ($timeline as $t)
                    <div style="display:flex;justify-content:space-between;align-items:center;padding:11px 0;border-bottom:1px solid #f1f5f9;">
                        <div>
                            <strong>{{ $t['jam_mulai'] ?: $t['jam_presensi'] ?: '-' }}</strong> &nbsp; {{ $t['kegiatan'] }}
                            <div class="muted">{{ $t['kategori'] }} @if ($t['lokasi']) &middot; {{ $t['lokasi'] }} @endif</div>
                        </div>
                        <div style="text-align:right;">
                            <span class="pill {{ $t['status'] }}">{{ $t['status_label'] }}</span>
                            <div class="muted" style="margin-top:2px;">{{ $t['metode_label'] }}</div>
                        </div>
                    </div>
                @empty
                    <div class="empty">Tidak ada kegiatan pada tanggal terpilih.</div>
                @endforelse
            </div>

        @elseif ($tab === 'laporan' && $laporan)
            <div class="panel">
                <form method="GET" action="{{ route('portal.anak', $anak['id']) }}" class="toolbar">
                    <input type="hidden" name="tab" value="laporan">
                    <label style="font-size:13px;">Periode</label>
                    <select name="periode">
                        <option value="harian" {{ ($laporan['periode'] ?? '') === 'harian' ? 'selected' : '' }}>Harian</option>
                        <option value="mingguan" {{ ($laporan['periode'] ?? '') === 'mingguan' ? 'selected' : '' }}>Mingguan</option>
                        <option value="bulanan" {{ ($laporan['periode'] ?? '') === 'bulanan' ? 'selected' : '' }}>Bulanan</option>
                    </select>
                    <label style="font-size:13px;">Tanggal</label>
                    <input type="date" name="tanggal" value="{{ $tanggal ?? now()->toDateString() }}">
                    @if ($kategoriKegiatan)
                        <label style="font-size:13px;">Kategori</label>
                        <select name="kategori_kegiatan_id">
                            <option value="">Semua</option>
                            @foreach ($kategoriKegiatan as $k)
                                <option value="{{ $k->id }}" {{ ($laporan['kategori_kegiatan_id'] ?? null) == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
                            @endforeach
                        </select>
                    @endif
                    <button class="btn" style="padding:8px 14px;">Tampilkan</button>
                </form>

                <div class="cards" style="margin-bottom:6px;">
                    <div class="stat"><div class="label">Tanggal</div><div class="value" style="font-size:16px;">{{ $laporan['start'] }} s/d {{ $laporan['end'] }}</div></div>
                    <div class="stat"><div class="label">Total</div><div class="value">{{ $laporan['ringkasan']['total'] }}</div></div>
                    <div class="stat"><div class="label">Hadir</div><div class="value" style="color:#15803d;">{{ $laporan['ringkasan']['hadir'] }}</div></div>
                    <div class="stat"><div class="label">Terlambat</div><div class="value" style="color:#a16207;">{{ $laporan['ringkasan']['terlambat'] }}</div></div>
                    <div class="stat"><div class="label">% Kehadiran</div><div class="value">{{ $laporan['ringkasan']['persentase_kehadiran'] }}%</div></div>
                </div>

                @if ($laporan['per_hari']->isNotEmpty())
                    <table>
                        <thead>
                            <tr><th>Tanggal</th><th>Total</th><th>Hadir</th><th>Terlambat</th><th>Izin</th><th>Sakit</th><th>Tidak Hadir</th></tr>
                        </thead>
                        <tbody>
                            @foreach ($laporan['per_hari'] as $d)
                                <tr>
                                    <td>{{ $d['tanggal_label'] }}</td>
                                    <td>{{ $d['total'] }}</td>
                                    <td>{{ $d['hadir'] }}</td>
                                    <td>{{ $d['terlambat'] }}</td>
                                    <td>{{ $d['izin'] }}</td>
                                    <td>{{ $d['sakit'] }}</td>
                                    <td>{{ $d['tidak_hadir'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="empty">Tidak ada data kehadiran pada periode ini.</div>
                @endif
            </div>

        @elseif ($tab === 'perkembangan' && $perkembangan)
            <div class="panel">
                <form method="GET" action="{{ route('portal.anak', $anak['id']) }}" class="toolbar">
                    <input type="hidden" name="tab" value="perkembangan">
                    <label style="font-size:13px;">Bulan</label>
                    <input type="month" name="bulan" value="{{ $bulan ?? now()->format('Y-m') }}">
                    <button class="btn" style="padding:8px 14px;">Tampilkan</button>
                </form>

                <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:16px;">
                    <div>
                        <div class="muted">{{ $perkembangan['bulan_label'] }}</div>
                        <div class="status-big">Status: {{ $perkembangan['status_perkembangan'] }}</div>
                    </div>
                    <div style="text-align:right;">
                        <div class="ringkas">Kehadiran <strong>{{ $perkembangan['persentase_kehadiran'] }}%</strong></div>
                        <div class="muted">Batas Baik: {{ $perkembangan['konfigurasi']['batas_baik'] }}% &middot; Perhatian: {{ $perkembangan['konfigurasi']['batas_perhatian'] }}%</div>
                    </div>
                </div>

                @if ($perkembangan['per_kategori']->isEmpty())
                    <div class="empty">Belum ada data pada bulan terpilih.</div>
                @else
                    @foreach ($perkembangan['per_kategori'] as $pk)
                        <div class="progress-wrap">
                            <div style="display:flex;justify-content:space-between;font-size:13px;">
                                <span>{{ $pk['kategori'] }}</span>
                                <span>{{ $pk['present'] }} / {{ $pk['total'] }} ({{ $pk['persentase_kehadiran'] }}%)</span>
                            </div>
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: {{ $pk['persentase_kehadiran'] }}%;"></div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>

        @elseif ($tab === 'pengajian' && $pengajian)
            <div class="panel">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
                    <h3 style="margin:0;">Hasil Belajar / Pengajian</h3>
                    <span class="muted">Terakhir update: {{ $pengajian['data']->max('tanggal_update') ?: '-' }}</span>
                </div>
                @forelse ($pengajian['data'] as $pg)
                    <div class="progress-wrap">
                        <div style="display:flex;justify-content:space-between;font-size:13px;font-weight:600;">
                            <span>{{ $pg['bidang'] }}</span>
                            @if ($pg['persentase'] !== null)
                                <span>{{ $pg['persentase'] }}%</span>
                            @endif
                        </div>
                        @if ($pg['posisi'])
                            <div class="ringkas">Sudah sampai: <strong>{{ $pg['posisi'] }}</strong></div>
                        @endif
                        @if ($pg['persentase'] !== null)
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: {{ $pg['persentase'] < 0 ? 0 : min($pg['persentase'], 100) }}%;"></div>
                            </div>
                        @endif
                        @if ($pg['keterangan'])
                            <div class="muted" style="margin-top:4px;">{{ $pg['keterangan'] }}</div>
                        @endif
                    </div>
                @empty
                    <div class="empty">Belum ada data kemampuan belajar / pengajian untuk santri ini.</div>
                @endforelse
            </div>

        @elseif ($tab === 'pelanggaran' && $pelanggaran)
            <div class="panel">
                <h3>Pelanggaran & Pembinaan</h3>
                @forelse ($pelanggaran['data'] as $pl)
                    <div style="padding:12px 0;border-bottom:1px solid #f1f5f9;">
                        <div style="display:flex;justify-content:space-between;align-items:center;">
                            <strong>{{ $pl['jenis'] }}</strong>
                            <span class="muted">{{ $pl['tanggal'] }}</span>
                        </div>
                        <div style="font-size:13px;color:#475569;margin-top:4px;">
                            @if ($pl['kategori']) {{ $pl['kategori'] }} @endif
                            @if ($pl['tingkat']) &middot; {{ $pl['tingkat'] }} @endif
                        </div>
                        @if ($pl['keterangan'])
                            <div style="font-size:13px;color:#64748b;margin-top:4px;">{{ $pl['keterangan'] }}</div>
                        @endif
                        @if ($pl['pembinaans']->isNotEmpty())
                            <div style="margin-top:8px;padding-left:14px;border-left:2px solid #e2e8f0;">
                                @foreach ($pl['pembinaans'] as $pb)
                                    <div style="font-size:13px;margin-top:4px;">
                                        <span class="pill {{ $pb['status'] }}">{{ $pb['status_label'] }}</span>
                                        <span class="muted"> &middot; {{ $pb['tanggal'] }} &middot; {{ $pb['pembina'] }}</span>
                                        @if ($pb['bentuk_pembinaan'])
                                            <div style="color:#475569;">{{ $pb['bentuk_pembinaan'] }}</div>
                                        @endif
                                        @if ($pb['konsekuensi'])
                                            <div class="muted">Konsekuensi: {{ $pb['konsekuensi'] }}</div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="empty">Tidak ada pelanggaran yang ditampilkan untuk santri ini.</div>
                @endforelse
            </div>

        @elseif ($tab === 'izin')
            <div class="panel">
                <h3>Ajukan Izin</h3>
                <form method="POST" action="{{ route('portal.izin.post', $anak['id']) }}" style="max-width:460px;">
                    @csrf
                    <div class="field">
                        <label>Jenis Izin</label>
                        <input type="text" name="jenis" placeholder="cth: Pulang, Dokter, Acara keluarga">
                    </div>
                    <div class="field">
                        <label>Tanggal Mulai</label>
                        <input type="date" name="tanggal_mulai" value="{{ now()->toDateString() }}" required>
                    </div>
                    <div class="field">
                        <label>Tanggal Selesai (opsional)</label>
                        <input type="date" name="tanggal_selesai">
                    </div>
                    <div class="field">
                        <label>Alasan</label>
                        <textarea name="alasan" rows="3"></textarea>
                    </div>
                    <button class="btn" type="submit">Ajukan Izin</button>
                </form>
            </div>

            <div class="panel">
                <h3>Riwayat Izin</h3>
                @forelse ($izins as $i)
                    <div style="padding:11px 0;border-bottom:1px solid #f1f5f9;">
                        <div style="display:flex;justify-content:space-between;align-items:center;">
                            <strong>{{ $i['jenis'] ?: 'Izin' }}</strong>
                            <span class="pill {{ $i['status'] }}">{{ $i['status_label'] }}</span>
                        </div>
                        <div style="font-size:13px;color:#64748b;margin-top:4px;">
                            {{ $i['tanggal_mulai'] }} @if ($i['tanggal_selesai'] && $i['tanggal_selesai'] !== $i['tanggal_mulai']) s/d {{ $i['tanggal_selesai'] }} @endif
                            @if ($i['alasan']) &middot; {{ $i['alasan'] }} @endif
                        </div>
                        @if ($i['catatan_pondok'])
                            <div style="font-size:13px;color:#334155;margin-top:4px;">Catatan pondok: {{ $i['catatan_pondok'] }}</div>
                        @endif
                    </div>
                @empty
                    <div class="empty">Belum ada pengajuan izin.</div>
                @endforelse
            </div>
        @endif
    </div>
</body>
</html>
