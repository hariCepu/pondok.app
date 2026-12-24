<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Code - {{ $qrcode->code }}</title>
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
            width: 10.5cm;
            height: 7.4cm;
            background: #fff;
            border-radius: 6px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
            display: flex;
            flex-direction: column;
        }
        .card-header {
            background: linear-gradient(135deg, #1e3a5f, #2d6a9f);
            color: #fff;
            text-align: center;
            padding: 6px 10px;
            flex-shrink: 0;
        }
        .card-header h1 {
            font-size: 8px;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            opacity: 0.9;
        }
        .card-header .title {
            font-size: 11px;
            font-weight: 700;
        }
        .card-body {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 4px;
        }
        .card-body .qr {
            display: inline-block;
            padding: 6px;
            background: #f8f8f8;
            border-radius: 6px;
        }
        .card-body .qr svg {
            display: block;
            width: 80px;
            height: 80px;
        }
        .card-body .code-text {
            font-size: 8px;
            font-weight: 600;
            color: #333;
            letter-spacing: 1px;
            background: #f0f0f0;
            display: inline-block;
            padding: 2px 8px;
            border-radius: 3px;
            margin-top: 3px;
        }
        .card-footer {
            text-align: center;
            padding: 3px 8px 6px;
            font-size: 6px;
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

        @media print {
            body {
                background: #fff;
                padding: 0;
                min-height: auto;
                display: flex;
                align-items: center;
                justify-content: center;
            }
            .card {
                box-shadow: none;
                border: 0.5px solid #ccc;
            }
            .btn-print { display: none; }
            @page {
                margin: 0;
                size: 10.5cm 7.4cm;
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
                <div class="qr">
                    {!! SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')->size(80)->generate($qrcode->code) !!}
                </div>
                <div class="code-text">{{ $qrcode->code }}</div>
            </div>
            <div class="card-footer">
                Scan QR untuk daftar kunjungan
            </div>
        </div>
        <button class="btn-print" onclick="window.print()">Cetak Kartu</button>
    </div>
</body>
</html>
