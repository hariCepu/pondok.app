<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NFC Scan Makan</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            text-align: center;
            padding: 30px;
            background: #f5f5f5;
        }
        .container {
            max-width: 400px;
            margin: 0 auto;
            background: #fff;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        h1 { font-size: 20px; color: #1e3a5f; margin-bottom: 20px; }
        .form-group { margin-bottom: 15px; text-align: left; }
        .form-group label { display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 4px; }
        .form-group select, .form-group input { width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px; }
        button {
            padding: 12px 24px; font-size: 16px; border: none; border-radius: 8px;
            cursor: pointer; margin: 5px;
        }
        .btn-scan { background: #1e3a5f; color: #fff; }
        .btn-scan:hover { background: #2d6a9f; }
        .btn-scan:disabled { opacity: 0.5; cursor: not-allowed; }

        #result { margin-top: 20px; padding: 15px; border-radius: 8px; font-size: 14px; }
        #result.success { background: #dcfce7; color: #166534; }
        #result.error { background: #fef2f2; color: #991b1b; }
        #result.info { background: #dbeafe; color: #1e40af; }

        .scan-nama { font-size: 18px; font-weight: 600; }
        .scan-info { color: #666; font-size: 13px; margin-top: 4px; }

        .rekap {
            margin-top: 20px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
        }
        .rekap-item {
            padding: 10px;
            border-radius: 6px;
            color: #fff;
        }
        .rekap-item .jml { font-size: 28px; font-weight: 800; }
        .rekap-item .lbl { font-size: 11px; opacity: 0.9; }
        .rekap-item.santri { background: #0ea5e9; }
        .rekap-item.pengurus { background: #f59e0b; }
        .rekap-item.tamu_umum { background: #22c55e; }
        .rekap-item.tamu_vvip { background: #ef4444; }

        .loading { display: inline-block; width: 20px; height: 20px; border: 3px solid #e5e7eb; border-top-color: #1e3a5f; border-radius: 50%; animation: spin 0.6s linear infinite; margin: 10px auto; }
        @keyframes spin { to { transform: rotate(360deg); } }
        .hidden { display: none; }
    </style>
</head>
<body>
    <div class="container">
        <h1>SCAN NFC — MAKAN</h1>

        <div class="form-group">
            <label>Jadwal Makan</label>
            <select id="jadwal_makan_id">
                <option value="">Pilih jadwal...</option>
            </select>
        </div>

        <button id="scanButton" class="btn-scan">SCAN NFC</button>
        <div id="loading" class="loading hidden"></div>
        <div id="result"></div>
        <div id="rekap" class="rekap hidden"></div>
    </div>

    <script>
        const resultDiv = document.getElementById('result');
        const scanBtn = document.getElementById('scanButton');
        const loadingDiv = document.getElementById('loading');
        const rekapDiv = document.getElementById('rekap');
        const jadwalSelect = document.getElementById('jadwal_makan_id');

        fetch('/api/jadwal-makan-aktif')
            .then(r => r.json())
            .then(data => {
                if (data.success && data.data.length > 0) {
                    data.data.forEach(j => {
                        const opt = document.createElement('option');
                        opt.value = j.id;
                        opt.textContent = j.nama + ' (' + j.jam_mulai.substr(0,5) + ' - ' + j.jam_selesai.substr(0,5) + ')';
                        jadwalSelect.appendChild(opt);
                    });
                    loadRekap();
                }
            });

        jadwalSelect.addEventListener('change', loadRekap);

        function loadRekap() {
            const id = jadwalSelect.value;
            if (!id) { rekapDiv.classList.add('hidden'); return; }

            fetch('/api/antrian-makan/rekap?jadwal_makan_id=' + id)
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        rekapDiv.innerHTML = '';
                        const items = [
                            { key: 'santri', label: 'Santri', color: '#0ea5e9' },
                            { key: 'pengurus', label: 'Pengurus', color: '#f59e0b' },
                            { key: 'tamu_umum', label: 'Tamu Umum', color: '#22c55e' },
                            { key: 'tamu_vvip', label: 'Tamu VVIP', color: '#ef4444' },
                        ];
                        items.forEach(item => {
                            const div = document.createElement('div');
                            div.className = 'rekap-item';
                            div.style.background = item.color;
                            div.innerHTML = `<div class="jml">${data.data[item.key] || 0}</div><div class="lbl">${item.label}</div>`;
                            rekapDiv.appendChild(div);
                        });
                        rekapDiv.classList.remove('hidden');
                    }
                });
        }

        scanBtn.addEventListener('click', async () => {
            resultDiv.innerHTML = '';
            resultDiv.className = '';
            const jadwalMakanId = jadwalSelect.value;
            if (!jadwalMakanId) {
                resultDiv.className = 'error';
                resultDiv.innerHTML = 'Pilih jadwal makan dulu';
                return;
            }
            if (!('NDEFReader' in window)) {
                resultDiv.className = 'error';
                resultDiv.innerHTML = 'HP tidak support NFC';
                return;
            }

            try {
                scanBtn.disabled = true;
                loadingDiv.classList.remove('hidden');
                resultDiv.className = 'info';
                resultDiv.innerHTML = 'Dekatkan kartu NFC ke HP...';

                const ndef = new NDEFReader();
                await ndef.scan();

                ndef.onreading = async (event) => {
                    const uid = event.serialNumber;
                    resultDiv.className = 'info';
                    resultDiv.innerHTML = 'Memproses...';

                    try {
                        const response = await fetch('/api/antrian-makan/scan', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ value: uid, jadwal_makan_id: jadwalMakanId })
                        });
                        const data = await response.json();

                        if (data.success) {
                            resultDiv.className = 'success';
                            resultDiv.innerHTML = `<div class="scan-nama">✓ ${data.data.nama}</div><div class="scan-info">${data.data.kategori} — ${data.data.jadwal}</div>`;
                        } else {
                            resultDiv.className = 'error';
                            resultDiv.innerHTML = data.message;
                        }
                    } catch (err) {
                        resultDiv.className = 'error';
                        resultDiv.innerHTML = 'Gagal terhubung ke server';
                    }

                    scanBtn.disabled = false;
                    loadingDiv.classList.add('hidden');
                    loadRekap();
                };

                ndef.onreadingerror = () => {
                    resultDiv.className = 'error';
                    resultDiv.innerHTML = 'Gagal membaca kartu. Coba lagi.';
                    scanBtn.disabled = false;
                    loadingDiv.classList.add('hidden');
                };

            } catch (error) {
                resultDiv.className = 'error';
                resultDiv.innerHTML = 'HP tidak support NFC';
                scanBtn.disabled = false;
                loadingDiv.classList.add('hidden');
            }
        });
    </script>
</body>
</html>
