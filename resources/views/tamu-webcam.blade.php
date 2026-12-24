@php
    $fotoState = $get('foto');
    $existingFoto = is_string($fotoState)
        && $fotoState !== ''
        && ! str_starts_with($fotoState, 'data:')
        && strlen($fotoState) <= 255
        ? $fotoState
        : null;
    $existingFotoUrl = $existingFoto
        ? \Illuminate\Support\Facades\Storage::disk('public')->url($existingFoto)
        : null;
@endphp

<div
    class="tamu-webcam"
    wire:ignore
    x-data="{
        stream: null,
        cameraActive: false,
        videoReady: false,
        starting: false,
        destroyed: false,
        error: '',
        photo: @js($existingFotoUrl),

        initWebcam() {
            this.destroyed = false;
        },

        async startCamera(video = null, wire = null) {
            if (this.starting || this.cameraActive || this.stream || this.destroyed) {
                return;
            }

            this.error = '';
            this.videoReady = false;
            this.starting = true;

            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                this.error = 'Browser ini tidak mendukung akses kamera. Gunakan browser modern melalui HTTPS atau localhost.';
                this.starting = false;
                return;
            }

            const videoEl = video || this.$refs.video;

            try {
                const stream = await navigator.mediaDevices.getUserMedia({ video: true, audio: false });

                if (this.destroyed) {
                    stream.getTracks().forEach((track) => track.stop());
                    return;
                }

                if (!videoEl) {
                    stream.getTracks().forEach((track) => track.stop());
                    this.error = 'Elemen preview kamera tidak ditemukan.';
                    return;
                }

                this.stream = stream;
                this.cameraActive = true;

                await new Promise((resolve) => requestAnimationFrame(() => resolve()));

                videoEl.muted = true;
                videoEl.srcObject = stream;

                try {
                    await videoEl.play();
                } catch (e) {}

                const ready = await this.waitForVideoReady(videoEl);

                if (!ready || this.destroyed) {
                    if (!this.destroyed) {
                        this.error = 'Preview kamera belum siap. Pastikan kamera tidak dipakai aplikasi lain lalu coba lagi.';
                    }

                    this.stopCamera(videoEl);
                    return;
                }

                this.videoReady = true;
            } catch (err) {
                if (!this.destroyed) {
                    this.error = this.mapCameraError(err);
                }

                this.stopCamera(videoEl);
            } finally {
                this.starting = false;
            }
        },

        async waitForVideoReady(videoEl, timeout = 10000) {
            const startedAt = Date.now();

            while (Date.now() - startedAt < timeout) {
                if (videoEl.videoWidth > 0 && videoEl.videoHeight > 0 && videoEl.readyState >= 2) {
                    return true;
                }

                await new Promise((resolve) => setTimeout(resolve, 100));
            }

            return false;
        },

        stopCamera(video = null) {
            if (this.stream) {
                this.stream.getTracks().forEach((track) => track.stop());
                this.stream = null;
            }

            const videoEl = video || this.$refs.video;

            if (videoEl) {
                try {
                    videoEl.pause();
                } catch (e) {}

                videoEl.srcObject = null;
            }

            this.cameraActive = false;
            this.videoReady = false;
        },

        capturePhoto(video = null, canvas = null, wire = null) {
            const videoEl = video || this.$refs.video;

            if (!videoEl || !this.videoReady || !videoEl.videoWidth || !videoEl.videoHeight) {
                this.error = 'Preview kamera belum siap. Tunggu sebentar lalu coba ambil foto lagi.';
                return;
            }

            const canvasEl = canvas || this.$refs.canvas;
            const maxDimension = 720;
            const scale = Math.min(1, maxDimension / Math.max(videoEl.videoWidth, videoEl.videoHeight));
            const width = Math.round(videoEl.videoWidth * scale);
            const height = Math.round(videoEl.videoHeight * scale);

            canvasEl.width = width;
            canvasEl.height = height;

            const context = canvasEl.getContext('2d');

            if (!context) {
                this.error = 'Browser tidak dapat memproses foto. Silakan coba lagi.';
                return;
            }

            context.drawImage(videoEl, 0, 0, width, height);

            const dataUrl = canvasEl.toDataURL('image/jpeg', 0.85);

            this.photo = dataUrl;
            this.error = '';
            wire?.set('data.foto', dataUrl, false);

            this.stopCamera(videoEl);
        },

        async retakePhoto(video = null, wire = null) {
            this.photo = null;
            this.error = '';
            wire?.set('data.foto', null, false);

            this.stopCamera(video);

            await this.startCamera(video, wire);
        },

        removePhoto(video = null, wire = null) {
            this.photo = null;
            this.error = '';

            this.stopCamera(video);
            wire?.set('data.foto', null, false);
        },

        mapCameraError(err) {
            const name = err && err.name ? err.name : '';

            if (name === 'NotAllowedError' || name === 'PermissionDeniedError' || name === 'SecurityError') {
                return 'Izin kamera ditolak. Aktifkan izin kamera pada pengaturan browser, lalu coba lagi.';
            }

            if (name === 'NotFoundError' || name === 'DevicesNotFoundError') {
                return 'Kamera tidak ditemukan pada perangkat ini.';
            }

            if (name === 'NotReadableError' || name === 'TrackStartError') {
                return 'Kamera sedang digunakan aplikasi lain atau tidak dapat dibaca.';
            }

            if (name === 'OverconstrainedError') {
                return 'Kamera tidak memenuhi kebutuhan perangkat yang tersedia.';
            }

            return 'Gagal mengakses kamera: ' + ((err && (err.message || err.name)) || 'kesalahan tidak diketahui');
        },

        destroy() {
            this.destroyed = true;
            this.stopCamera(this.$refs.video);
        },
    }"
    x-init="initWebcam()"
    x-on:pagehide.window="stopCamera($refs.video)"
    x-on:beforeunload.window="stopCamera($refs.video)"
    x-on:livewire:navigating.window="stopCamera($refs.video)"
>
    <div class="tamu-webcam-grid">
        <div class="tamu-webcam-stage">
            <img x-show="photo" :src="photo" alt="Foto pengunjung" style="display:none;" />

            <video x-ref="video" x-show="cameraActive && !photo" autoplay playsinline muted style="display:none;width:100%;height:100%;object-fit:cover;"></video>

            <div class="tamu-webcam-placeholder" x-show="!photo && !cameraActive" style="display:none;">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0ZM18.75 10.5h.008v.008h-.008V10.5Z" />
                </svg>
                <span>Kamera belum aktif. Tekan "Aktifkan Kamera" untuk melihat preview pengunjung.</span>
            </div>

            <div class="tamu-webcam-live" x-show="cameraActive && videoReady && !photo" style="display:none;">Kamera Aktif</div>
        </div>

        <div class="tamu-webcam-side">
            <div class="tamu-webcam-title">FOTO PENGUNJUNG</div>

            <div class="tamu-webcam-hint">
                Pastikan wajah pengunjung terlihat jelas di tengah frame. Kamera hanya meminta akses video, tanpa mikrofon.
            </div>

            <div class="tamu-webcam-error" x-show="error" x-text="error" style="display:none;"></div>

            <div class="tamu-webcam-actions">
                <template x-if="!photo && !cameraActive">
                    <button type="button" class="tamu-btn tamu-btn-primary" @click="startCamera($refs.video, $wire)" :disabled="starting">
                        <span x-text="starting ? 'Membuka kamera...' : 'Aktifkan Kamera'"></span>
                    </button>
                </template>

                <template x-if="cameraActive && !photo">
                    <div style="display:flex;flex-wrap:wrap;gap:0.55rem;width:100%;">
                        <button type="button" class="tamu-btn tamu-btn-teal" @click="capturePhoto($refs.video, $refs.canvas, $wire)" :disabled="starting || !videoReady">
                            <span x-text="videoReady ? 'Ambil Foto' : 'Menyiapkan kamera...'"></span>
                        </button>
                        <button type="button" class="tamu-btn tamu-btn-soft" @click="stopCamera($refs.video)">Tutup Kamera</button>
                    </div>
                </template>

                <template x-if="photo">
                    <div style="display:flex;flex-wrap:wrap;gap:0.55rem;width:100%;">
                        <button type="button" class="tamu-btn tamu-btn-primary" @click="retakePhoto($refs.video, $wire)">Ambil Ulang Foto</button>
                        <button type="button" class="tamu-btn tamu-btn-danger" @click="removePhoto($refs.video, $wire)">Hapus Foto</button>
                    </div>
                </template>
            </div>

            <div class="tamu-webcam-hint" x-show="photo" style="display:none;">
                Foto sudah siap. Foto akan tersimpan bersama data penerimaan tamu saat formulir disimpan.
            </div>
        </div>
    </div>

    <canvas x-ref="canvas" style="display:none;"></canvas>
</div>
