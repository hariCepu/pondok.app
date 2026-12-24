<div class="tamu-qr-scanner tamu-qr-scanner-form" x-data="{ scanner: null, showScanner: false, loading: false, error: '' }">
    <template x-if="showScanner">
        <div class="mb-2 tamu-qr-scanner-open">
            <div class="text-center" x-show="loading">
                <p class="text-gray-500 text-sm tamu-qr-scanner-loading">Memuat kamera...</p>
            </div>
            <div class="text-center text-red-500 text-xs tamu-qr-scanner-error" x-text="error" x-show="error"></div>
            <div id="qr-reader-form" class="tamu-qr-reader" style="width:100%;max-width:300px;margin:0 auto;" x-init="
                error = '';
                if (typeof Html5Qrcode === 'undefined') {
                    loading = true;
                    let s = document.createElement('script');
                    s.src = 'https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js';
                    s.onload = () => { loading = false; startReader(); };
                    s.onerror = () => { loading = false; error = 'Gagal memuat library'; };
                    document.head.appendChild(s);
                } else {
                    startReader();
                }
                function startReader() {
                    loading = true;
                    const reader = new Html5Qrcode('qr-reader-form');
                    scanner = reader;
                    reader.start(
                        { facingMode: 'environment' },
                        { fps: 10, qrbox: { width: 200, height: 200 } },
                        (decodedText) => {
                            reader.stop().catch(() => {});
                            scanner = null;
                            showScanner = false;
                            $wire.set('data.qrcode', decodedText);
                        },
                        () => {}
                    ).then(() => { loading = false; }).catch((err) => {
                        loading = false;
                        error = 'Tidak bisa akses kamera: ' + err;
                        showScanner = false;
                    });
                }
            "></div>
            <div class="text-center mt-1">
                <button type="button"
                    class="text-xs px-2 py-1 rounded bg-gray-200 hover:bg-gray-300 tamu-qr-close-btn"
                    @click="showScanner = false; if(scanner) { scanner.stop().catch(() => {}); scanner = null; }">
                    Tutup Kamera
                </button>
            </div>
        </div>
    </template>
    <template x-if="!showScanner">
        <div class="mb-2 tamu-qr-scanner-idle">
            <button type="button"
                class="w-full text-sm px-3 py-2 rounded bg-primary-600 text-white hover:bg-primary-500 tamu-qr-scan-btn"
                @click="showScanner = true">
                Scan QR via Kamera
            </button>
        </div>
    </template>
</div>
