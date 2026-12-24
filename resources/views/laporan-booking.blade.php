<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Booking Kunjungan</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #fff;
            padding: 30px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 3px double #1e3a5f;
        }
        .header h1 {
            font-size: 24px;
            color: #1e3a5f;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 4px;
        }
        .header p {
            font-size: 13px;
            color: #666;
        }
        .summary {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }
        .summary-item {
            flex: 1;
            min-width: 140px;
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 16px 20px;
            text-align: center;
        }
        .summary-item .label {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #888;
            margin-bottom: 6px;
        }
        .summary-item .value {
            font-size: 28px;
            font-weight: 700;
            color: #1e3a5f;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        thead th {
            background: #1e3a5f;
            color: #fff;
            padding: 10px 12px;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            text-align: left;
        }
        tbody td {
            padding: 10px 12px;
            border-bottom: 1px solid #e9ecef;
            font-size: 13px;
        }
        tbody tr:nth-child(even) {
            background: #f8f9fa;
        }
        tbody tr:hover {
            background: #e9ecef;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .badge {
            display: inline-block;
            padding: 2px 10px;
            border-radius: 10px;
            font-size: 11px;
            font-weight: 600;
        }
        .badge-menunggu { background: #fef3c7; color: #92400e; }
        .badge-masuk { background: #d1fae5; color: #065f46; }
        .badge-selesai { background: #dbeafe; color: #1e40af; }
        .badge-belum { background: #f3f4f6; color: #6b7280; }
        .footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #e9ecef;
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            color: #888;
        }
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

        @media print {
            body { padding: 15px; }
            .btn-print { display: none; }
            .summary-item { break-inside: avoid; }
            thead th { background: #1e3a5f !important; color: #fff !important; }
            @page {
                margin: 0.6in;
                size: landscape;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ config('app.name') }}</h1>
        <p>LAPORAN BOOKING KUNJUNGAN</p>
        <p>Periode: {{ $tanggalAwal }} - {{ $tanggalAkhir }}</p>
    </div>

    <div class="summary">
        <div class="summary-item">
            <div class="label">Total Booking</div>
            <div class="value">{{ $totalBooking }}</div>
        </div>
        <div class="summary-item">
            <div class="label">Total Tamu</div>
            <div class="value">{{ $totalTamu }}</div>
        </div>
        <div class="summary-item">
            <div class="label">Laki-laki</div>
            <div class="value">{{ $totalLaki }}</div>
        </div>
        <div class="summary-item">
            <div class="label">Wanita</div>
            <div class="value">{{ $totalWanita }}</div>
        </div>
        <div class="summary-item">
            <div class="label">Anak-anak</div>
            <div class="value">{{ $totalAnak }}</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Rombongan</th>
                <th>Ketua</th>
                <th>No. HP</th>
                <th>Asal</th>
                <th class="text-center">Laki</th>
                <th class="text-center">Wanita</th>
                <th class="text-center">Anak</th>
                <th class="text-center">Total</th>
                <th class="text-center">Status</th>
                <th>Tgl Booking</th>
            </tr>
        </thead>
        <tbody>
            @forelse($bookings as $i => $booking)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td><strong>{{ $booking->nama_rombongan }}</strong></td>
                <td>{{ $booking->ketua_rombongan }}</td>
                <td>{{ $booking->nomor_hp_ketua ?? '-' }}</td>
                <td>{{ $booking->asal ?? '-' }}</td>
                <td class="text-center">{{ $booking->jumlah_laki_dewasa }}</td>
                <td class="text-center">{{ $booking->jumlah_wanita_dewasa }}</td>
                <td class="text-center">{{ $booking->jumlah_anak_anak }}</td>
                <td class="text-center"><strong>{{ $booking->total_tamu }}</strong></td>
                <td class="text-center">
                    @php
                        $status = $booking->tamuRombongan?->status_kunjungan ?? null;
                    @endphp
                    @if($status)
                        <span class="badge badge-{{ strtolower($status) }}">{{ $status }}</span>
                    @else
                        <span class="badge badge-belum">Belum diproses</span>
                    @endif
                </td>
                <td>{{ $booking->created_at->format('d M Y H:i') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="11" class="text-center" style="padding: 30px; color: #999;">
                    Tidak ada data booking kunjungan
                </td>
            </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr style="background: #f0f4f8; font-weight: 700;">
                <td colspan="5" class="text-right"><strong>GRAND TOTAL</strong></td>
                <td class="text-center">{{ $totalLaki }}</td>
                <td class="text-center">{{ $totalWanita }}</td>
                <td class="text-center">{{ $totalAnak }}</td>
                <td class="text-center">{{ $totalTamu }}</td>
                <td></td>
                <td></td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        <span>Dicetak pada: {{ now()->format('d M Y H:i') }}</span>
        <span>Total Data: {{ $totalBooking }} booking</span>
    </div>

    <button class="btn-print" onclick="window.print()">Cetak Laporan</button>
</body>
</html>
