@php
    $hasil = $hasil ?? null;
@endphp

<div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="md:col-span-2">
            <label for="scan_kode" class="block text-sm font-medium mb-1">Kode Santri (QR / RFID)</label>
            <div class="flex gap-2">
                <input type="text"
                    id="scan_kode"
                    wire:model.defer="kode"
                    wire:keydown.enter="scan"
                    autofocus
                    autocomplete="off"
                    placeholder="Scan / ketik kode, lalu Enter..."
                    class="w-full rounded-lg border border-gray-300 dark:border-gray-600 px-4 py-3 text-lg focus:border-amber-500 focus:ring-amber-500">
                <button type="button"
                    wire:click="scan"
                    class="inline-flex items-center gap-2 rounded-lg bg-amber-500 px-5 py-3 text-white font-semibold hover:bg-amber-600">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" /></svg>
                    Scan
                </button>
            </div>
            <div class="mt-2 text-xs" style="color:#6b7280">
                Ketik kode QR/RFID santri lalu tekan Enter, atau gunakan kamera barcode di samping.
            </div>
        </div>

        <div class="md:col-span-1">
            <div class="text-sm font-medium mb-1">Kamera Barcode</div>
            <p class="text-xs mb-2" style="color:#6b7280">Buka kamera untuk memindai QR otomatis.</p>
            <button type="button"
                onclick="startBarcodeScan(window.Livewire.find('{{ $this->getId() }}'))"
                class="w-full inline-flex items-center justify-center gap-2 rounded-lg border border-amber-500 px-4 py-3 text-amber-600 font-semibold hover:bg-amber-50 dark:hover:bg-amber-500/10">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5zM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0113.5 9.375v-4.5zM6.75 6.75h.75v.75h-.75v-.75zM6.75 16.5h.75v.75h-.75v-.75zM16.5 6.75h.75v.75h-.75v-.75zM13.5 13.5h.75v.75h-.75v-.75zM13.5 19.5h.75v.75h-.75v-.75zM19.5 13.5h.75v.75h-.75v-.75zM19.5 19.5h.75v.75h-.75v-.75zM16.5 16.5h.75v.75h-.75v-.75z" /></svg>
                Buka Kamera
            </button>
            <div id="scan_camera_area" class="hidden mt-3">
                <video id="scan_camera_video" playsinline muted class="w-full rounded-lg border"></video>
                <div class="flex gap-2 mt-2">
                    <button type="button" onclick="stopBarcodeScan()"
                        class="text-xs rounded bg-gray-200 dark:bg-gray-700 px-3 py-1.5">Tutup</button>
                    <span id="scan_camera_status" class="text-xs self-center" style="color:#6b7280"></span>
                </div>
            </div>
        </div>
    </div>

    <script type="text/javascript">
        window.jsQrLoaded = window.jsQrLoaded || false;
        if (!window.jsQrLoaded) {
            var s = document.createElement('script');
            s.src = 'https://cdn.jsdelivr.net/npm/jsqr@1.4.0/dist/jsQR.js';
            s.onload = function () { window.jsQrLoaded = true; };
            document.head.appendChild(s);
        }

        window.__scanStream = window.__scanStream || null;
        window.__scanRaf = window.__scanRaf || null;

        function startBarcodeScan(livewire) {
            var area = document.getElementById('scan_camera_area');
            var video = document.getElementById('scan_camera_video');
            var status = document.getElementById('scan_camera_status');

            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                status.textContent = 'Kamera tidak didukung browser.';
                return;
            }

            if (window.__scanStream) { stopBarcodeScan(); }

            navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' } })
                .then(function (stream) {
                    window.__scanStream = stream;
                    video.srcObject = stream;
                    video.play();
                    area.classList.remove('hidden');
                    status.textContent = 'Arahkan ke barcode QR...';

                    function tick() {
                        if (video.readyState === video.HAVE_ENOUGH_DATA && window.jsQrLoaded) {
                            try {
                                var canvas = document.createElement('canvas');
                                canvas.width = video.videoWidth;
                                canvas.height = video.videoHeight;
                                var ctx = canvas.getContext('2d');
                                ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
                                var imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
                                var code = jsQR(imageData.data, imageData.width, imageData.height, {
                                    inversionAttempts: 'dontInvert'
                                });
                                if (code && code.data) {
                                    stopBarcodeScan();
                                    if (livewire) {
                                        livewire.set('kode', code.data);
                                        livewire.call('scan', code.data);
                                    } else {
                                        var input = document.getElementById('scan_kode');
                                        if (input) input.value = code.data;
                                    }
                                    return;
                                }
                            } catch (e) {
                                status.textContent = 'Gagal membaca frame.';
                            }
                        }
                        window.__scanRaf = requestAnimationFrame(tick);
                    }
                    window.__scanRaf = requestAnimationFrame(tick);
                })
                .catch(function () {
                    status.textContent = 'Tidak bisa mengakses kamera.';
                });
        }

        function stopBarcodeScan() {
            if (window.__scanRaf) { cancelAnimationFrame(window.__scanRaf); window.__scanRaf = null; }
            if (window.__scanStream) {
                window.__scanStream.getTracks().forEach(function (t) { t.stop(); });
                window.__scanStream = null;
            }
            var video = document.getElementById('scan_camera_video');
            if (video) { video.srcObject = null; }
            var area = document.getElementById('scan_camera_area');
            if (area) area.classList.add('hidden');
        }
    </script>

    @if ($hasil)
        @php
            $success = (bool) $hasil['success'];
            $warna = $success
                ? 'border-emerald-500 bg-emerald-50 dark:bg-emerald-500/10'
                : 'border-amber-500 bg-amber-50 dark:bg-amber-500/10';
            $iconClass = $success ? 'text-emerald-600' : 'text-amber-600';
        @endphp
        <div class="mt-4 rounded-lg border-2 p-4 {{ $warna }}">
            <div class="flex items-center gap-3">
                <span class="text-3xl {{ $iconClass }}">{!! $success ? '&#10003;' : '&#9888;' !!}</span>
                <div>
                    <div class="text-lg font-bold">{{ $hasil['santri_nama'] }}
                        <span class="text-sm font-normal" style="color:#6b7280">(NIS {{ $hasil['santri_nis'] }})</span>
                    </div>
                    <div class="text-sm" style="color:#6b7280">{{ $hasil['message'] }}</div>
                    @if ($success)
                        <div class="mt-1 flex flex-wrap gap-2 items-center">
                            @if ($hasil['kegiatan'])
                                <x-filament::badge color="gray">{{ $hasil['kegiatan'] }}</x-filament::badge>
                            @endif
                            <x-filament::badge color="emerald">{{ $hasil['status_label'] }}</x-filament::badge>
                            @if ($hasil['jam_presensi'])
                                <span class="text-xs font-mono" style="color:#6b7280">{{ $hasil['jam_presensi'] }}</span>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif
</div>
