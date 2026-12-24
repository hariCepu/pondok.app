@php
    $data = $this->getData(request());
@endphp

<div class="kamar-report">
    <style>
        .kamar-report {
            max-width: 100%;
            padding: 0.25rem 0 2rem;
            color: #1e293b;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        .kamar-report-header {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-start;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 1rem;
            padding: 1.1rem 1.25rem;
            border: 1px solid #bbf7d0;
            border-radius: 1rem;
            background: linear-gradient(135deg, #f0fdf4 0%, #ffffff 62%);
            box-shadow: 0 18px 40px -32px rgba(20, 83, 45, 0.55);
        }

        .kamar-report-title {
            margin: 0;
            font-size: 1.25rem;
            font-weight: 800;
            letter-spacing: -0.01em;
            color: #14532d;
        }

        .kamar-report-subtitle {
            margin: 0.25rem 0 0;
            font-size: 0.8rem;
            color: #475569;
        }

        .kamar-report-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.5rem;
        }

        .kamar-report-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            min-height: 2.35rem;
            padding: 0.5rem 0.95rem;
            border: 1px solid transparent;
            border-radius: 0.7rem;
            font-size: 0.78rem;
            font-weight: 700;
            line-height: 1;
            text-decoration: none;
            cursor: pointer;
            transition: background 0.15s ease, border-color 0.15s ease, transform 0.15s ease;
        }

        .kamar-report-btn:hover {
            transform: translateY(-1px);
        }

        .kamar-report-btn.is-primary {
            background: #166534;
            color: #ffffff;
        }

        .kamar-report-btn.is-primary:hover {
            background: #14532d;
        }

        .kamar-report-btn.is-excel {
            border-color: #15803d;
            background: #ffffff;
            color: #166534;
        }

        .kamar-report-btn.is-excel:hover {
            background: #f0fdf4;
        }

        .kamar-report-btn.is-secondary {
            border-color: #cbd5e1;
            background: #ffffff;
            color: #334155;
        }

        .kamar-report-btn.is-secondary:hover {
            background: #f8fafc;
        }

        .kamar-report-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem 1.25rem;
            margin-bottom: 0.9rem;
            font-size: 0.74rem;
            color: #475569;
        }

        .kamar-report-filters {
            margin-bottom: 1rem;
            padding: 1rem 1.1rem;
            border: 1px solid #bbf7d0;
            border-radius: 1rem;
            background: #ffffff;
            box-shadow: 0 16px 34px -30px rgba(20, 83, 45, 0.45);
        }

        .kamar-report-filter-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 0.7rem;
            align-items: end;
        }

        .kamar-report-field {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
            min-width: 0;
        }

        .kamar-report-label {
            font-size: 0.65rem;
            font-weight: 800;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: #166534;
        }

        .kamar-report-input,
        .kamar-report-select {
            width: 100%;
            min-height: 2.3rem;
            padding: 0.45rem 0.65rem;
            border: 1px solid #86efac;
            border-radius: 0.65rem;
            background: #ffffff;
            color: #14532d;
            font-size: 0.78rem;
            outline: none;
        }

        .kamar-report-input:focus,
        .kamar-report-select:focus {
            border-color: #166534;
            box-shadow: 0 0 0 3px rgba(134, 239, 172, 0.35);
        }

        .kamar-report-filter-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            grid-column: 1 / -1;
            justify-content: flex-end;
            padding-top: 0.15rem;
        }

        .kamar-report-stats {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.75rem;
            margin-bottom: 0.85rem;
        }

        .kamar-report-stat {
            padding: 0.85rem 1rem;
            border: 1px solid #bbf7d0;
            border-left: 4px solid #15803d;
            border-radius: 0.85rem;
            background: #f7fdf9;
        }

        .kamar-report-stat span {
            display: block;
            font-size: 0.68rem;
            font-weight: 800;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: #166534;
        }

        .kamar-report-stat strong {
            display: block;
            margin-top: 0.2rem;
            font-size: 1.5rem;
            line-height: 1.1;
            color: #14532d;
        }

        .kamar-report-categories {
            margin-bottom: 1rem;
            padding: 0.8rem 0.9rem;
            border: 1px solid #dcfce7;
            border-radius: 0.85rem;
            background: #ffffff;
        }

        .kamar-report-categories-title {
            margin-bottom: 0.55rem;
            font-size: 0.68rem;
            font-weight: 800;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: #166534;
        }

        .kamar-report-category-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .kamar-report-category {
            min-width: 130px;
            flex: 1 1 150px;
            padding: 0.55rem 0.65rem;
            border: 1px solid #dcfce7;
            border-radius: 0.65rem;
            background: #f8fafc;
        }

        .kamar-report-category span {
            display: block;
            font-size: 0.68rem;
            font-weight: 700;
            color: #475569;
        }

        .kamar-report-category strong {
            display: block;
            margin-top: 0.15rem;
            font-size: 0.82rem;
            color: #14532d;
        }

        .kamar-report-category small {
            display: block;
            font-size: 0.68rem;
            color: #64748b;
        }

        .kamar-report-table-wrap {
            overflow-x: auto;
            border: 1px solid #bbf7d0;
            border-radius: 0.85rem;
            background: #ffffff;
        }

        .kamar-report-table {
            width: 100%;
            min-width: 1220px;
            border-collapse: collapse;
            table-layout: fixed;
            font-size: 0.72rem;
        }

        .kamar-report-table th {
            padding: 0.55rem 0.45rem;
            border-bottom: 1px solid #86efac;
            background: #166534;
            color: #ffffff;
            font-size: 0.62rem;
            font-weight: 800;
            line-height: 1.25;
            text-align: left;
            letter-spacing: 0.02em;
            text-transform: uppercase;
            vertical-align: middle;
            overflow-wrap: anywhere;
        }

        .kamar-report-table td {
            padding: 0.5rem 0.45rem;
            border-bottom: 1px solid #dcfce7;
            color: #334155;
            line-height: 1.35;
            vertical-align: top;
            overflow-wrap: anywhere;
            word-break: break-word;
        }

        .kamar-report-table tbody tr:nth-child(even) td {
            background: #f8fafc;
        }

        .kamar-report-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .kamar-report-table td.is-center {
            text-align: center;
        }

        .kamar-report-empty {
            padding: 1.5rem 1rem !important;
            text-align: center;
            color: #64748b !important;
            font-style: italic;
        }

        .kamar-report-footer {
            margin-top: 0.65rem;
            font-size: 0.7rem;
            color: #64748b;
        }

        @media (max-width: 1024px) {
            .kamar-report-filter-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 640px) {
            .kamar-report-filter-grid,
            .kamar-report-stats {
                grid-template-columns: minmax(0, 1fr);
            }

            .kamar-report-filter-actions {
                justify-content: flex-start;
            }
        }

        @if ($data['printMode'])
        .fi-topbar,
        .fi-sidebar,
        .fi-sidebar-close-overlay,
        .fi-header {
            display: none !important;
        }

        .fi-layout {
            display: block !important;
        }

        .fi-main-ctn {
            margin-inline-start: 0 !important;
        }

        .fi-main {
            width: 100% !important;
            max-width: none !important;
            padding: 0 !important;
        }

        .kamar-report {
            padding: 0 !important;
        }

        .kamar-no-print {
            display: none !important;
        }
        @endif

        @page {
            size: A4 landscape;
            margin: 10mm;
        }

        @media print {
            html,
            body {
                background: #ffffff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .fi-topbar,
            .fi-sidebar,
            .fi-sidebar-close-overlay,
            .fi-header,
            .kamar-no-print {
                display: none !important;
            }

            .fi-layout {
                display: block !important;
            }

            .fi-main-ctn {
                margin-inline-start: 0 !important;
            }

            .fi-main {
                width: 100% !important;
                max-width: none !important;
                padding: 0 !important;
            }

            .kamar-report {
                max-width: none !important;
                padding: 0 !important;
            }

            .kamar-report-header {
                padding: 0 0 6px !important;
                border: 0 !important;
                border-bottom: 1.5px solid #14532d !important;
                border-radius: 0 !important;
                box-shadow: none !important;
            }

            .kamar-report-title {
                font-size: 15pt !important;
            }

            .kamar-report-subtitle,
            .kamar-report-meta {
                font-size: 8pt !important;
                color: #334155 !important;
            }

            .kamar-report-stats {
                gap: 6px !important;
                margin-bottom: 6px !important;
            }

            .kamar-report-stat,
            .kamar-report-categories {
                padding: 5px 7px !important;
                border: 1px solid #94a3b8 !important;
                border-radius: 0 !important;
                background: #ffffff !important;
                box-shadow: none !important;
            }

            .kamar-report-stat strong {
                font-size: 12pt !important;
            }

            .kamar-report-categories {
                margin-bottom: 7px !important;
            }

            .kamar-report-category {
                padding: 4px 5px !important;
                border: 1px solid #cbd5e1 !important;
                border-radius: 0 !important;
                background: #ffffff !important;
            }

            .kamar-report-table-wrap {
                overflow: visible !important;
                border: 1px solid #64748b !important;
                border-radius: 0 !important;
            }

            .kamar-report-table {
                width: 100% !important;
                min-width: 0 !important;
                table-layout: fixed !important;
                font-size: 6.7pt !important;
            }

            .kamar-report-table thead {
                display: table-header-group !important;
            }

            .kamar-report-table tr {
                break-inside: avoid !important;
                page-break-inside: avoid !important;
            }

            .kamar-report-table th {
                padding: 4px 3px !important;
                border: 0.5px solid #475569 !important;
                background: #dcfce7 !important;
                color: #14532d !important;
                font-size: 6.2pt !important;
            }

            .kamar-report-table td {
                padding: 4px 3px !important;
                border: 0.5px solid #94a3b8 !important;
                color: #0f172a !important;
                font-size: 6.7pt !important;
            }

            .kamar-report-table tbody tr:nth-child(even) td {
                background: #ffffff !important;
            }
        }
    </style>

    <div class="kamar-report-header">
        <div>
            <h1 class="kamar-report-title">Laporan Kamar Terisi Tamu</h1>
            <p class="kamar-report-subtitle">Daftar kamar yang sedang terisi berdasarkan transaksi check-in aktif.</p>
        </div>
        <div class="kamar-report-actions kamar-no-print">
            <a href="{{ $data['printUrl'] }}" target="_blank" rel="noopener" class="kamar-report-btn is-primary">
                Cetak Laporan
            </a>
            <a href="{{ $data['excelUrl'] }}" class="kamar-report-btn is-excel">
                Download Excel
            </a>
        </div>
    </div>

    <div class="kamar-report-meta">
        <span><strong>Tanggal Cetak:</strong> {{ $data['tanggalCetak'] }}</span>
        <span><strong>Filter:</strong> {{ $data['filterText'] }}</span>
    </div>

    <form method="GET" action="{{ route('filament.admin.pages.laporan-kamar-terisi') }}" class="kamar-report-filters kamar-no-print">
        <div class="kamar-report-filter-grid">
            <label class="kamar-report-field">
                <span class="kamar-report-label">Tanggal Check-In Dari</span>
                <input type="date" name="tanggal_checkin_dari" value="{{ $data['filters']['tanggal_checkin_dari'] }}" class="kamar-report-input">
            </label>

            <label class="kamar-report-field">
                <span class="kamar-report-label">Tanggal Check-In Sampai</span>
                <input type="date" name="tanggal_checkin_sampai" value="{{ $data['filters']['tanggal_checkin_sampai'] }}" class="kamar-report-input">
            </label>

            <label class="kamar-report-field">
                <span class="kamar-report-label">Kategori Tamu</span>
                <select name="kategori_tamu_id" class="kamar-report-select">
                    <option value="">Semua Kategori Tamu</option>
                    @foreach ($data['options']['kategoriTamuList'] as $kategori)
                        <option value="{{ $kategori->id }}" @selected((string) $data['filters']['kategori_tamu_id'] === (string) $kategori->id)>{{ $kategori->nama }}</option>
                    @endforeach
                </select>
            </label>

            <label class="kamar-report-field">
                <span class="kamar-report-label">Jenis Kamar</span>
                <select name="jenis_kamar_id" class="kamar-report-select">
                    <option value="">Semua Jenis Kamar</option>
                    @foreach ($data['options']['kamarList'] as $kamar)
                        <option value="{{ $kamar->id }}" @selected((string) $data['filters']['jenis_kamar_id'] === (string) $kamar->id)>{{ $kamar->nama_kamar }}</option>
                    @endforeach
                </select>
            </label>

            <label class="kamar-report-field">
                <span class="kamar-report-label">Tipe Kamar</span>
                <select name="tipe_kamar_id" class="kamar-report-select">
                    <option value="">Semua Tipe Kamar</option>
                    @foreach ($data['options']['tipeKamarList'] as $tipe)
                        <option value="{{ $tipe->id }}" @selected((string) $data['filters']['tipe_kamar_id'] === (string) $tipe->id)>{{ $tipe->nama }}</option>
                    @endforeach
                </select>
            </label>

            <label class="kamar-report-field">
                <span class="kamar-report-label">Pencarian Nama Tamu / Nomor Kamar</span>
                <input type="search" name="search" value="{{ $data['filters']['search'] }}" placeholder="Ketik nama tamu atau nomor kamar..." class="kamar-report-input">
            </label>

            <div class="kamar-report-filter-actions">
                <button type="submit" class="kamar-report-btn is-primary">Tampilkan</button>
                <a href="{{ route('filament.admin.pages.laporan-kamar-terisi') }}" class="kamar-report-btn is-secondary">Reset</a>
            </div>
        </div>
    </form>

    <div class="kamar-report-stats">
        <div class="kamar-report-stat">
            <span>Total Kamar Terisi</span>
            <strong>{{ $data['summary']['totalKamarTerisi'] }}</strong>
        </div>
        <div class="kamar-report-stat">
            <span>Total Jumlah Penghuni</span>
            <strong>{{ $data['summary']['totalPenghuni'] }}</strong>
        </div>
    </div>

    @if ($data['summary']['kategori']->isNotEmpty())
        <div class="kamar-report-categories">
            <div class="kamar-report-categories-title">Ringkasan Berdasarkan Kategori Tamu</div>
            <div class="kamar-report-category-grid">
                @foreach ($data['summary']['kategori'] as $kategori)
                    <div class="kamar-report-category">
                        <span>{{ $kategori['nama'] }}</span>
                        <strong>{{ $kategori['jumlah_kamar'] }} kamar terisi</strong>
                        <small>{{ $kategori['jumlah_penghuni'] }} penghuni</small>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <div class="kamar-report-table-wrap">
        <table class="kamar-report-table">
            <colgroup>
                <col style="width: 3%">
                <col style="width: 9%">
                <col style="width: 9%">
                <col style="width: 7%">
                <col style="width: 13%">
                <col style="width: 8%">
                <col style="width: 6%">
                <col style="width: 8%">
                <col style="width: 8%">
                <col style="width: 6%">
                <col style="width: 13%">
                <col style="width: 10%">
            </colgroup>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nomor/Nama Kamar</th>
                    <th>Jenis Kamar</th>
                    <th>Tipe Kamar</th>
                    <th>Nama Tamu</th>
                    <th>Kategori Tamu</th>
                    <th>Jumlah Penghuni</th>
                    <th>Tanggal Check-In</th>
                    <th>Rencana Check-Out</th>
                    <th>Lama Menginap</th>
                    <th>Petugas Check-In</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data['rows'] as $row)
                    <tr>
                        <td class="is-center">{{ $row['no'] }}</td>
                        <td>{{ $row['nomor_kamar'] }}</td>
                        <td>{{ $row['jenis_kamar'] }}</td>
                        <td>{{ $row['tipe_kamar'] }}</td>
                        <td>{{ $row['nama_tamu'] }}</td>
                        <td>{{ $row['kategori_tamu'] }}</td>
                        <td class="is-center">{{ $row['jumlah_penghuni'] }}</td>
                        <td class="is-center">{{ $row['tanggal_checkin'] }}</td>
                        <td class="is-center">{{ $row['tanggal_rencana_checkout'] }}</td>
                        <td class="is-center">{{ $row['lama_menginap'] }} hari</td>
                        <td>{{ $row['petugas_checkin'] }}</td>
                        <td>{{ $row['keterangan'] }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="12" class="kamar-report-empty">Tidak ada kamar yang sedang terisi sesuai filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="kamar-report-footer kamar-no-print">
        Menampilkan {{ $data['summary']['totalKamarTerisi'] }} kamar terisi dengan total {{ $data['summary']['totalPenghuni'] }} penghuni.
    </div>

    @if ($data['printMode'])
        <script>
            window.addEventListener('load', function () {
                window.setTimeout(function () {
                    window.print();
                }, 700);
            });
        </script>
    @endif
</div>
