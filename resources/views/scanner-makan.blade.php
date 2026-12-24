<div x-data="{ scanner: null, showScanner: false, loading: false, error: '' }">
    <template x-if="showScanner">
        <div class="mb-4">
            <div class="text-center" x-show="loading">
                <p class="text-gray-500">Memuat kamera...</p>
            </div>
            <div class="text-center text-red-500 text-sm" x-text="error" x-show="error"></div>
            <div id="qr-reader-makan" style="width:100%;max-width:400px;margin:0 auto;" x-init="
                error = '';
                if (typeof Html5Qrcode === 'undefined') {
                    loading = true;
                    let s = document.createElement('script');
                    s.src = 'https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js';
                    s.onload = () => { loading = false; startReader(); };
                    s.onerror = () => { loading = false; error = 'Gagal memuat library scanner'; };
                    document.head.appendChild(s);
                } else {
                    startReader();
                }
                function startReader() {
                    loading = true;
                    const reader = new Html5Qrcode('qr-reader-makan');
                    scanner = reader;
                    reader.start(
                        { facingMode: 'environment' },
                        { fps: 10, qrbox: { width: 250, height: 250 } },
                        (decodedText) => {
                            reader.stop().catch(() => {});
                            scanner = null;
                            showScanner = false;
                            $wire.set('qrcode', decodedText);
                            $wire.call('scanByQrcode');
                        },
                        () => {}
                    ).then(() => { loading = false; }).catch((err) => {
                        loading = false;
                        error = 'Tidak bisa akses kamera: ' + err;
                        showScanner = false;
                    });
                }
            "></div>
            <div class="text-center mt-2">
                <button type="button"
                    class="text-sm px-3 py-1 rounded bg-gray-200 hover:bg-gray-300"
                    @click="showScanner = false; if(scanner) { scanner.stop().catch(() => {}); scanner = null; }">
                    Tutup Kamera
                </button>
            </div>
        </div>
    </template>
    <template x-if="!showScanner">
        <div class="text-center mb-4">
            <button type="button"
                class="px-4 py-2 rounded bg-primary-600 text-white hover:bg-primary-500"
                @click="showScanner = true">
                Scan QR via Kamera
            </button>
        </div>
    </template>
</div>
