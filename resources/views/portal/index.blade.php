<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Portal Wali Santri</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f1f5f9;
            min-height: 100vh;
        }
        .topbar {
            background: linear-gradient(135deg, #0f172a, #1e293b);
            color: #fff;
            padding: 16px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .topbar h1 { font-size: 18px; font-weight: 600; }
        .topbar .meta { font-size: 13px; color: #cbd5e1; margin-top: 2px; }
        .topbar form { display: inline; }
        .btn-logout {
            background: rgba(255,255,255,.12);
            color: #fff;
            border: 1px solid rgba(255,255,255,.2);
            border-radius: 8px;
            padding: 8px 14px;
            font-size: 13px;
            cursor: pointer;
        }
        .btn-logout:hover { background: rgba(255,255,255,.2); }
        .wrap { max-width: 900px; margin: 28px auto; padding: 0 20px; }
        .greeting { margin-bottom: 20px; }
        .greeting h2 { font-size: 20px; color: #0f172a; }
        .greeting p { color: #64748b; font-size: 14px; margin-top: 4px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 16px; }
        .card {
            display: block;
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 4px 14px rgba(15,23,42,.08);
            padding: 20px;
            text-decoration: none;
            color: inherit;
            transition: transform .15s, box-shadow .15s;
            border: 1px solid #e2e8f0;
        }
        .card:hover { transform: translateY(-3px); box-shadow: 0 10px 24px rgba(15,23,42,.14); }
        .avatar {
            width: 56px; height: 56px;
            border-radius: 50%;
            background: #3b82f6;
            color: #fff;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px; font-weight: 700;
            margin-bottom: 12px;
            object-fit: cover;
            overflow: hidden;
        }
        .card h3 { font-size: 16px; color: #0f172a; }
        .card .badge {
            display: inline-block;
            font-size: 11px;
            background: #dbeafe; color: #1d4ed8;
            border-radius: 999px; padding: 3px 10px; margin: 8px 0;
        }
        .card .badge.off { background: #fee2e2; color: #b91c1c; }
        .card p { font-size: 13px; color: #64748b; margin-top: 2px; }
        .empty {
            background: #fff; border: 1px dashed #cbd5e1; border-radius: 14px;
            padding: 40px; text-align: center; color: #64748b; font-size: 14px;
        }
        @media (max-width: 480px) {
            .topbar { align-items: flex-start; }
            .btn-logout { margin-top: 8px; }
        }
    </style>
</head>
<body>
    <div class="topbar">
        <div>
            <h1>{{ $siteTitle }}</h1>
            <div class="meta">Selamat datang, {{ $user->name }}</div>
        </div>
        <form method="POST" action="{{ route('portal.logout') }}" onsubmit="return confirm('Keluar dari portal?')">
            @csrf
            <button type="submit" class="btn-logout">Keluar</button>
        </form>
    </div>

    <div class="wrap">
        <div class="greeting">
            <h2>Anak / Santri Anda</h2>
            <p>Pilih salah satu untuk melihat dashboard, kehadiran & laporan.</p>
        </div>

        @if ($anak->isEmpty())
            <div class="empty">
                Belum ada santri yang terhubung ke akun Anda.<br>
                Silakan hubungi pihak pondok.
            </div>
        @else
            <div class="grid">
                @foreach ($anak as $a)
                    <a class="card" href="{{ route('portal.anak', $a['id']) }}">
                        <div class="avatar">
                            @if ($a['foto'])
                                <img src="{{ $a['foto'] }}" alt="" style="width:100%;height:100%;object-fit:cover;">
                            @else
                                {{ strtoupper(mb_substr($a['nama'], 0, 1)) }}
                            @endif
                        </div>
                        <h3>{{ $a['nama'] }}</h3>
                        <span class="badge {{ $a['aktif'] ? '' : 'off' }}">
                            {{ $a['aktif'] ? 'Aktif' : 'Non-aktif' }}
                        </span>
                        <p>{{ $a['nis'] }}</p>
                        <p>{{ $a['kelas'] ? 'Kelas: '.$a['kelas'] : '' }}</p>
                        <p>{{ $a['kamar'] ? 'Kamar: '.$a['kamar'] : '' }}</p>
                        @if ($a['hubungan'])
                            <p>Hubungan: {{ $a['hubungan'] }}</p>
                        @endif
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</body>
</html>
