<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ID Card - {{ $tamu->nama_tamu }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: #f0f0f0;
        }
        .card {
            width: 320px;
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
        }
        .card-header {
            background: linear-gradient(135deg, #1e3a5f, #2d6a9f);
            color: #fff;
            text-align: center;
            padding: 20px 16px 16px;
        }
        .card-header h1 {
            font-size: 14px;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            opacity: 0.9;
        }
        .card-header .title {
            font-size: 18px;
            font-weight: 700;
            margin-top: 4px;
        }
        .card-body {
            padding: 24px 20px 20px;
            text-align: center;
        }
        .card-body .name {
            font-size: 22px;
            font-weight: 700;
            color: #1e3a5f;
            margin-bottom: 16px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .card-body .qr {
            display: inline-block;
            padding: 12px;
            background: #f8f8f8;
            border-radius: 8px;
            margin-bottom: 16px;
        }
        .card-body .qr svg {
            display: block;
            width: 140px;
            height: 140px;
        }
        .card-body .info {
            font-size: 13px;
            color: #555;
            line-height: 1.6;
        }
        .card-body .info table {
            margin: 0 auto;
            border-collapse: collapse;
        }
        .card-body .info td {
            padding: 2px 6px;
            text-align: left;
        }
        .card-body .info td:first-child {
            font-weight: 600;
            color: #333;
            text-align: right;
        }
        .card-footer {
            text-align: center;
            padding: 8px 16px 16px;
            font-size: 11px;
            color: #999;
        }
        .card-footer .barcode-line {
            height: 28px;
            background: repeating-linear-gradient(
                90deg,
                #333 0px, #333 2px,
                transparent 2px, transparent 4px
            );
            margin-bottom: 8px;
            max-width: 240px;
            margin-left: auto;
            margin-right: auto;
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
            body {
                background: #fff;
                padding: 0;
                min-height: auto;
            }
            .card {
                box-shadow: none;
                border: 1px solid #ddd;
                page-break-after: always;
                width: 300px;
            }
            .btn-print { display: none; }
            @page {
                margin: 0.5in;
                size: auto;
            }
        }
    </style>
</head>
<body>
    <div>
        <div class="card">
            <div class="card-header">
                <h1>{{ config('app.name') }}</h1>
                <div class="title">KARTU TAMU</div>
            </div>
            <div class="card-body">
                <div class="name">{{ $tamu->nama_tamu }}</div>
                <div class="qr">
                    {!! SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')->size(140)->generate($tamu->qrcode) !!}
                </div>
                <div class="info">
                    <table>
                        @if($tamu->keperluan)
                        <tr>
                            <td>Keperluan</td>
                            <td>: {{ $tamu->keperluan }}</td>
                        </tr>
                        @endif
                        <tr>
                            <td>Tanggal</td>
                            <td>: {{ $tamu->tanggal_kunjungan?->format('d M Y') ?? now()->format('d M Y') }}</td>
                        </tr>
                        @if($tamu->bertemu_dengan)
                        <tr>
                            <td>Bertemu</td>
                            <td>: {{ $tamu->bertemu_dengan }}</td>
                        </tr>
                        @endif
                        @if($tamu->asal)
                        <tr>
                            <td>Asal</td>
                            <td>: {{ $tamu->asal }}</td>
                        </tr>
                        @endif
                    </table>
                </div>
            </div>
            <div class="card-footer">
                <div class="barcode-line"></div>
                <div>ID: {{ $tamu->qrcode }} | {{ $tamu->tanggal_kunjungan?->format('d/m/Y') ?? now()->format('d/m/Y') }}</div>
            </div>
        </div>
        <button class="btn-print" onclick="window.print()">Cetak ID Card</button>
    </div>
</body>
</html>
