<script>
    window.tamuQrScanner = function () {
        return {
            state: 'idle',
            statusLabel: 'Siap Memindai',
            message: '',
            stream: null,
            streamActive: false,
            starting: false,
            scanning: false,
            processing: false,
            rafId: null,
            lastFrameAt: 0,
            lastCode: '',
            resultTimer: null,
            canvas: null,
            jsQrPromise: null,
            startToken: 0,
            _onPageHide: null,
            _onBeforeUnload: null,
            _onNavigating: null,

            init() {
                this._onPageHide = () => this.stopCamera();
                this._onBeforeUnload = () => this.stopCamera();
                this._onNavigating = () => this.stopCamera();

                window.addEventListener('pagehide', this._onPageHide);
                window.addEventListener('beforeunload', this._onBeforeUnload);
                document.addEventListener('livewire:navigating', this._onNavigating);

                this.loadLibrary().catch(() => {});
            },

            destroy() {
                if (this._onPageHide) window.removeEventListener('pagehide', this._onPageHide);
                if (this._onBeforeUnload) window.removeEventListener('beforeunload', this._onBeforeUnload);
                if (this._onNavigating) document.removeEventListener('livewire:navigating', this._onNavigating);

                this.clearResultTimer();
                this.stopCamera();
            },

            clearResultTimer() {
                if (this.resultTimer) {
                    window.clearTimeout(this.resultTimer);
                    this.resultTimer = null;
                }
            },

            loadLibrary() {
                if (typeof window.jsQR === 'function') {
                    return Promise.resolve();
                }

                if (this.jsQrPromise) {
                    return this.jsQrPromise;
                }

                this.jsQrPromise = new Promise((resolve, reject) => {
                    const script = document.createElement('script');
                    script.src = '{{ asset('js/vendor/jsQR.min.js') }}?v=1.4.0';
                    script.async = true;
                    script.onload = () => {
                        if (typeof window.jsQR === 'function') {
                            resolve();
                        } else {
                            this.jsQrPromise = null;
                            reject(new Error('Library pemindai QR tidak tersedia.'));
                        }
                    };
                    script.onerror = () => {
                        this.jsQrPromise = null;
                        reject(new Error('Gagal memuat library pemindai QR. Periksa koneksi lalu coba lagi.'));
                    };
                    document.head.appendChild(script);
                });

                return this.jsQrPromise;
            },

            async openStream() {
                const attempts = [
                    { video: { facingMode: { ideal: 'environment' }, width: { ideal: 1280 }, height: { ideal: 720 } }, audio: false },
                    { video: { facingMode: 'environment' }, audio: false },
                    { video: true, audio: false },
                ];

                let lastError = null;

                for (const constraints of attempts) {
                    try {
                        const stream = await navigator.mediaDevices.getUserMedia(constraints);

                        if (stream.getVideoTracks().length > 0) {
                            return stream;
                        }

                        stream.getTracks().forEach((track) => track.stop());
                        lastError = new Error('Perangkat kamera tidak memberikan video.');
                    } catch (error) {
                        lastError = error;

                        if (error && ['NotAllowedError', 'PermissionDeniedError', 'SecurityError', 'NotFoundError', 'DevicesNotFoundError'].includes(error.name)) {
                            break;
                        }
                    }
                }

                throw lastError || new Error('Kamera tidak tersedia.');
            },

            cameraErrorMessage(error) {
                const name = error && error.name ? error.name : '';

                if (['NotAllowedError', 'PermissionDeniedError'].includes(name)) {
                    return 'Izin kamera ditolak. Izinkan akses kamera di pengaturan browser, lalu tekan Scan Ulang.';
                }

                if (['NotFoundError', 'DevicesNotFoundError'].includes(name)) {
                    return 'Kamera tidak ditemukan. Pastikan perangkat memiliki kamera yang terhubung.';
                }

                if (['NotReadableError', 'TrackStartError'].includes(name)) {
                    return 'Kamera sedang digunakan aplikasi lain atau tidak dapat dibaca. Tutup aplikasi tersebut lalu coba lagi.';
                }

                if (name === 'OverconstrainedError') {
                    return 'Kamera tidak mendukung pengaturan yang diminta. Coba gunakan kamera lain atau perangkat lain.';
                }

                if (name === 'SecurityError') {
                    return 'Akses kamera memerlukan halaman localhost atau HTTPS.';
                }

                return error && error.message
                    ? error.message
                    : 'Kamera tidak tersedia. Periksa izin kamera lalu tekan Scan Ulang.';
            },

            waitForVideoReady(video) {
                return new Promise((resolve, reject) => {
                    const startedAt = Date.now();

                    const check = () => {
                        if (!this.stream) {
                            reject(new Error('Kamera dihentikan.'));
                            return;
                        }

                        if (video.videoWidth > 0 && video.videoHeight > 0 && video.readyState >= 2) {
                            resolve();
                            return;
                        }

                        if (Date.now() - startedAt > 10000) {
                            reject(new Error('Preview kamera tidak kunjung aktif. Coba muat ulang halaman.'));
                            return;
                        }

                        window.setTimeout(check, 100);
                    };

                    check();
                });
            },

            async start() {
                if (this.starting || this.scanning || this.processing) {
                    return;
                }

                this.clearResultTimer();
                this.stopCamera();
                const token = ++this.startToken;
                this.starting = true;
                this.processing = false;
                this.lastCode = '';
                this.message = '';
                this.state = 'loading';
                this.statusLabel = 'Menyiapkan Kamera';

                try {
                    if (!window.isSecureContext || !navigator.mediaDevices || typeof navigator.mediaDevices.getUserMedia !== 'function') {
                        throw new Error('Akses kamera memerlukan halaman localhost atau HTTPS dan browser yang mendukung mediaDevices.');
                    }

                    await this.loadLibrary();

                    if (token !== this.startToken) {
                        return;
                    }

                    const video = this.$refs.video;

                    if (!video) {
                        throw new Error('Elemen preview kamera tidak ditemukan.');
                    }

                    const stream = await this.openStream();

                    if (token !== this.startToken) {
                        stream.getTracks().forEach((track) => track.stop());
                        return;
                    }

                    this.stream = stream;
                    this.streamActive = true;

                    await new Promise((resolve) => window.requestAnimationFrame(() => resolve()));

                    if (token !== this.startToken) {
                        this.stopCamera();
                        return;
                    }

                    video.srcObject = stream;
                    video.muted = true;
                    await video.play();

                    if (token !== this.startToken) {
                        this.stopCamera();
                        return;
                    }

                    await this.waitForVideoReady(video);

                    if (token !== this.startToken) {
                        this.stopCamera();
                        return;
                    }

                    this.starting = false;
                    this.scanning = true;
                    this.state = 'active';
                    this.statusLabel = 'Kamera Aktif';
                    this.message = 'Arahkan QR Code tamu ke area kamera.';
                    this.tick(0);
                } catch (error) {
                    if (token !== this.startToken) {
                        return;
                    }

                    this.starting = false;
                    this.scanning = false;
                    this.processing = false;
                    this.stopCamera();
                    this.state = 'error';
                    this.statusLabel = 'Gagal';
                    this.message = this.cameraErrorMessage(error);
                }
            },

            stopCamera() {
                this.startToken = (this.startToken || 0) + 1;
                this.scanning = false;

                if (this.rafId !== null) {
                    window.cancelAnimationFrame(this.rafId);
                    this.rafId = null;
                }

                if (this.stream) {
                    this.stream.getTracks().forEach((track) => {
                        try {
                            track.stop();
                        } catch (error) {
                            // Track bisa saja sudah berhenti.
                        }
                    });
                    this.stream = null;
                }

                const video = this.$refs ? this.$refs.video : null;

                if (video) {
                    try {
                        video.pause();
                    } catch (error) {
                        // Abaikan bila video belum sempat diputar.
                    }

                    try {
                        video.srcObject = null;
                    } catch (error) {
                        // Abaikan bila elemen sudah dilepas.
                    }
                }

                this.streamActive = false;
            },

            stop() {
                this.clearResultTimer();
                this.stopCamera();
                this.starting = false;
                this.scanning = false;
                this.processing = false;
                this.lastCode = '';
                this.state = 'idle';
                this.statusLabel = 'Kamera Dihentikan';
                this.message = 'Kamera sudah dihentikan. Tekan Mulai Scan untuk memindai lagi.';
            },

            tick(timestamp) {
                if (!this.scanning || this.processing || !this.stream) {
                    return;
                }

                if (timestamp - this.lastFrameAt >= 110) {
                    this.lastFrameAt = timestamp;
                    this.scanFrame();
                }

                if (this.scanning && !this.processing && this.stream) {
                    this.rafId = window.requestAnimationFrame((nextTimestamp) => this.tick(nextTimestamp));
                }
            },

            scanFrame() {
                const video = this.$refs.video;

                if (!video || video.readyState < 2 || !video.videoWidth || !video.videoHeight || typeof window.jsQR !== 'function') {
                    return;
                }

                const maxWidth = 640;
                const scale = Math.min(1, maxWidth / video.videoWidth);
                const width = Math.max(1, Math.round(video.videoWidth * scale));
                const height = Math.max(1, Math.round(video.videoHeight * scale));

                if (!this.canvas) {
                    this.canvas = document.createElement('canvas');
                }

                if (this.canvas.width !== width || this.canvas.height !== height) {
                    this.canvas.width = width;
                    this.canvas.height = height;
                }

                const context = this.canvas.getContext('2d', { willReadFrequently: true });

                if (!context) {
                    return;
                }

                try {
                    context.drawImage(video, 0, 0, width, height);
                    const imageData = context.getImageData(0, 0, width, height);
                    const result = window.jsQR(imageData.data, imageData.width, imageData.height, {
                        inversionAttempts: 'dontInvert',
                    });

                    if (result && result.data) {
                        this.handleDecoded(result.data);
                    }
                } catch (error) {
                    // Frame kamera bisa belum siap; coba lagi di frame berikutnya.
                }
            },

            async handleDecoded(rawCode) {
                const code = String(rawCode || '').trim();

                if (!code || this.processing || this.lastCode === code) {
                    return;
                }

                this.lastCode = code;
                this.processing = true;
                this.scanning = false;
                this.stopCamera();
                this.state = 'processing';
                this.statusLabel = 'Memproses QR';
                this.message = 'QR terbaca, memvalidasi data tamu...';

                const wire = this.$wire || (() => {
                    const root = this.$el.closest('[wire\\:id]');
                    const id = root ? root.getAttribute('wire:id') : null;

                    return id && window.Livewire && typeof window.Livewire.find === 'function'
                        ? window.Livewire.find(id)
                        : null;
                })();

                if (!wire) {
                    this.processing = false;
                    this.state = 'error';
                    this.statusLabel = 'Gagal';
                    this.message = 'Komponen Livewire tidak ditemukan. Muat ulang halaman lalu coba lagi.';
                    return;
                }

                this.clearResultTimer();
                this.resultTimer = window.setTimeout(() => {
                    if (this.processing) {
                        this.processing = false;
                        this.state = 'error';
                        this.statusLabel = 'Gagal';
                        this.message = 'Validasi QR tidak mendapat respons. Tekan Scan Ulang.';
                    }
                }, 12000);

                try {
                    await wire.call('scanQrcode', code);
                } catch (error) {
                    this.clearResultTimer();
                    this.processing = false;
                    this.state = 'error';
                    this.statusLabel = 'Gagal';
                    this.message = 'Gagal memvalidasi QR ke server. Periksa koneksi lalu tekan Scan Ulang.';
                }
            },

            onScanResult(detail) {
                if (!this.processing) {
                    return;
                }

                this.clearResultTimer();
                this.processing = false;
                this.scanning = false;
                this.stopCamera();

                const result = detail || {};
                const type = result.status || 'error';

                if (type === 'success' || type === 'info') {
                    this.state = 'success';
                    this.statusLabel = 'QR Berhasil Dibaca';
                } else {
                    this.state = 'error';
                    this.statusLabel = 'Gagal';
                }

                this.message = result.message || (type === 'success'
                    ? 'QR berhasil divalidasi.'
                    : 'QR tidak dikenal atau tidak valid.');
            },
        };
    };
</script>

<div wire:ignore class="tamu-scan-shell" x-data="tamuQrScanner()" x-on:qr-scan-result.window="onScanResult($event.detail)">
    <style>
        .tamu-scan-shell {
            margin-bottom: 1rem;
            color: #1e293b;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        .tamu-scan-card {
            max-width: 760px;
            margin: 0 auto;
            padding: 1rem;
            border: 1px solid #bbf7d0;
            border-radius: 1rem;
            background: #ffffff;
            box-shadow: 0 18px 40px -32px rgba(20, 83, 45, 0.55);
        }

        .tamu-scan-head {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-start;
            justify-content: space-between;
            gap: 0.75rem;
            margin-bottom: 0.75rem;
        }

        .tamu-scan-title {
            margin: 0;
            font-size: 0.98rem;
            font-weight: 800;
            color: #14532d;
        }

        .tamu-scan-subtitle {
            margin: 0.15rem 0 0;
            font-size: 0.76rem;
            color: #64748b;
        }

        .tamu-scan-status {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.35rem 0.65rem;
            border-radius: 9999px;
            background: #f1f5f9;
            color: #475569;
            font-size: 0.7rem;
            font-weight: 800;
            white-space: nowrap;
        }

        .tamu-scan-status .dot {
            width: 0.45rem;
            height: 0.45rem;
            border-radius: 9999px;
            background: #94a3b8;
        }

        .tamu-scan-status.is-active {
            background: #dcfce7;
            color: #166534;
        }

        .tamu-scan-status.is-active .dot {
            background: #16a34a;
            box-shadow: 0 0 0 4px rgba(22, 163, 74, 0.14);
        }

        .tamu-scan-status.is-processing {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .tamu-scan-status.is-processing .dot {
            background: #2563eb;
        }

        .tamu-scan-status.is-success {
            background: #dcfce7;
            color: #166534;
        }

        .tamu-scan-status.is-success .dot {
            background: #16a34a;
        }

        .tamu-scan-status.is-error {
            background: #fee2e2;
            color: #991b1b;
        }

        .tamu-scan-status.is-error .dot {
            background: #dc2626;
        }

        .tamu-scan-preview {
            position: relative;
            overflow: hidden;
            width: 100%;
            aspect-ratio: 4 / 3;
            min-height: 220px;
            max-height: 420px;
            border-radius: 0.8rem;
            border: 2px solid #86efac;
            background: #0f172a;
        }

        .tamu-scan-video {
            width: 100%;
            height: 100%;
            display: block;
            object-fit: cover;
            background: #0f172a;
        }

        .tamu-scan-placeholder {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            padding: 1rem;
            background: linear-gradient(145deg, #f0fdf4 0%, #f8fafc 100%);
            color: #166534;
            text-align: center;
        }

        .tamu-scan-placeholder svg {
            width: 3rem;
            height: 3rem;
            color: #16a34a;
        }

        .tamu-scan-placeholder p {
            margin: 0;
            font-size: 0.78rem;
            color: #64748b;
        }

        .tamu-scan-frame {
            position: absolute;
            top: 50%;
            left: 50%;
            width: min(62%, 270px);
            aspect-ratio: 1;
            transform: translate(-50%, -50%);
            border: 3px solid rgba(255, 255, 255, 0.92);
            border-radius: 1rem;
            box-shadow: 0 0 0 9999px rgba(15, 23, 42, 0.32);
            pointer-events: none;
        }

        .tamu-scan-frame::before,
        .tamu-scan-frame::after {
            content: "";
            position: absolute;
            background: #4ade80;
            border-radius: 9999px;
        }

        .tamu-scan-frame::before {
            top: 0;
            bottom: 0;
            left: 50%;
            width: 2px;
            transform: translateX(-50%);
            opacity: 0.7;
        }

        .tamu-scan-frame::after {
            left: 0;
            right: 0;
            top: 50%;
            height: 2px;
            transform: translateY(-50%);
            opacity: 0.7;
        }

        .tamu-scan-message {
            margin: 0.7rem 0 0;
            padding: 0.55rem 0.7rem;
            border-radius: 0.6rem;
            background: #f8fafc;
            color: #475569;
            font-size: 0.76rem;
            line-height: 1.4;
        }

        .tamu-scan-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-top: 0.75rem;
        }

        .tamu-scan-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            min-height: 2.4rem;
            padding: 0.5rem 1rem;
            border: 1px solid transparent;
            border-radius: 0.7rem;
            font-size: 0.78rem;
            font-weight: 800;
            line-height: 1;
            cursor: pointer;
            transition: background 0.15s ease, transform 0.15s ease;
        }

        .tamu-scan-btn:hover {
            transform: translateY(-1px);
        }

        .tamu-scan-btn.is-primary {
            background: #166534;
            color: #ffffff;
        }

        .tamu-scan-btn.is-primary:hover {
            background: #14532d;
        }

        .tamu-scan-btn.is-danger {
            border-color: #dc2626;
            background: #ffffff;
            color: #b91c1c;
        }

        .tamu-scan-btn.is-danger:hover {
            background: #fef2f2;
        }

        @media (max-width: 640px) {
            .tamu-scan-card {
                padding: 0.75rem;
            }

            .tamu-scan-preview {
                min-height: 200px;
            }

            .tamu-scan-actions .tamu-scan-btn {
                flex: 1 1 auto;
            }
        }
    </style>

    <div class="tamu-scan-card">
        <div class="tamu-scan-head">
            <div>
                <h3 class="tamu-scan-title">Scan QR Via Kamera</h3>
                <p class="tamu-scan-subtitle">Gunakan kamera belakang jika tersedia, atau kamera lain yang terhubung.</p>
            </div>
            <span class="tamu-scan-status" x-bind:class="'is-' + state">
                <span class="dot"></span>
                <span x-text="statusLabel">Siap Memindai</span>
            </span>
        </div>

        <div class="tamu-scan-preview">
            <video x-ref="video" class="tamu-scan-video" autoplay playsinline muted x-show="streamActive"></video>

            <div class="tamu-scan-placeholder" x-show="!streamActive">
                <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0ZM18.75 10.5h.008v.008h-.008V10.5Z" />
                </svg>
                <p x-text="state === 'loading' ? 'Menyiapkan kamera...' : (state === 'idle' ? 'Kamera belum aktif. Tekan Mulai Scan untuk mengaktifkan kamera.' : 'Preview kamera akan tampil di sini.')"></p>
            </div>

            <div class="tamu-scan-frame" x-show="streamActive"></div>
        </div>

        <p class="tamu-scan-message" x-show="message" x-text="message"></p>

        <div class="tamu-scan-actions">
            <button
                type="button"
                class="tamu-scan-btn is-primary"
                x-show="!starting && !scanning && !processing && state !== 'success' && state !== 'error'"
                x-on:click="start()"
            >
                Mulai Scan
            </button>

            <button
                type="button"
                class="tamu-scan-btn is-danger"
                x-show="starting || scanning"
                x-on:click="stop()"
            >
                Hentikan Scan
            </button>

            <button
                type="button"
                class="tamu-scan-btn is-primary"
                x-show="!starting && !scanning && (state === 'success' || state === 'error')"
                x-on:click="start()"
            >
                Scan Ulang
            </button>
        </div>
    </div>
</div>
