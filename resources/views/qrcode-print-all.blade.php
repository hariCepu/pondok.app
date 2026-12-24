<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print QR Code - {{ $page }} Halaman</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
        }
        .card {
            width: 10.5cm;
            height: 7.4cm;
            border: 0.5px solid #ccc;
            display: flex;
            flex-direction: column;
            text-align: center;
            overflow: hidden;
            page-break-after: always;
        }
        .card-header {
            background: linear-gradient(135deg, #1e3a5f, #2d6a9f);
            color: #fff;
            padding: 4px 6px;
            flex-shrink: 0;
        }
        .card-header h1 {
            font-size: 7px;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            opacity: 0.9;
        }
        .card-header .title {
            font-size: 9px;
            font-weight: 700;
        }
        .card-body {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2px;
        }
        .card-body .qr svg {
            width: 70px;
            height: 70px;
            display: block;
        }
        .card-body .code-text {
            font-size: 7px;
            font-weight: 600;
            color: #333;
            letter-spacing: 1px;
            background: #f0f0f0;
            display: inline-block;
            padding: 1px 6px;
            border-radius: 2px;
            margin-top: 2px;
        }
        .card-footer {
            padding: 2px 4px 4px;
            font-size: 5.5px;
            color: #999;
            flex-shrink: 0;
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
        .page-info {
            text-align: center;
            margin-bottom: 10px;
            font-size: 12px;
            color: #666;
        }

        @media print {
            .btn-print { display: none; }
            .page-info { display: none; }
            .card { border: 0.5px solid #ccc; }
            @page {
                margin: 0;
                size: 10.5cm 7.4cm;
            }
        }
    </style>
</head>
<body>
    <div class="page-info">
        Cetak sampai halaman {{ $page }} | Total {{ $qrcodes->count() }} QR Code
    </div>
    <button class="btn-print" onclick="window.print()">Cetak Semua</button>
    @foreach ($qrcodes as $qrcode)
        <div class="card">
            <div class="card-header">
                <h1>{{ config('app.name') }}</h1>
                <div class="title">KARTU TAMU</div>
            </div>
            <div class="card-body">
                <div class="qr">
                    {!! SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')->size(70)->generate($qrcode->code) !!}
                </div>
                <div class="code-text">{{ $qrcode->code }}</div>
            </div>
            <div class="card-footer">
                Scan QR untuk daftar kunjungan
            </div>
        </div>
    @endforeach
</body>
</html>
