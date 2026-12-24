<div class="pondok-topbar-tools">
    <button
        id="pondokInstallBtn"
        type="button"
        class="pondok-install-btn"
        hidden
        aria-label="Install aplikasi"
        title="Install aplikasi"
    >
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
        </svg>
        <span class="pondok-install-label">Install App</span>
    </button>

    <details id="pondokDisplayMenu" class="pondok-display-menu">
        <summary class="pondok-topbar-tool-btn" title="Pengaturan tampilan" aria-label="Pengaturan tampilan">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 1 1-3 0m3 0a1.5 1.5 0 1 0-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-9.75 0h9.75" />
            </svg>
        </summary>

        <div class="pondok-display-panel" role="dialog" aria-label="Pengaturan tampilan aplikasi">
            <div class="pondok-display-panel-head">
                <strong>Tampilan Aplikasi</strong>
                <span>Preferensi tersimpan aman di browser ini.</span>
            </div>

            <div class="pondok-pref-group">
                <span class="pondok-pref-label">Sidebar</span>
                <div class="pondok-segmented" role="group" aria-label="Mode sidebar">
                    <button type="button" data-pondok-sidebar="expanded">Lebar</button>
                    <button type="button" data-pondok-sidebar="collapsed">Ringkas</button>
                </div>
            </div>

            <div class="pondok-pref-group">
                <span class="pondok-pref-label">Ukuran Konten</span>
                <div class="pondok-segmented" role="group" aria-label="Ukuran konten">
                    <button type="button" data-pondok-width="comfortable">Nyaman</button>
                    <button type="button" data-pondok-width="wide">Luas</button>
                    <button type="button" data-pondok-width="full">Penuh</button>
                </div>
            </div>

            <div class="pondok-pref-group">
                <span class="pondok-pref-label">Kepadatan</span>
                <div class="pondok-segmented" role="group" aria-label="Kepadatan tampilan">
                    <button type="button" data-pondok-density="comfortable">Nyaman</button>
                    <button type="button" data-pondok-density="compact">Padat</button>
                </div>
            </div>

            <div class="pondok-pref-group">
                <span class="pondok-pref-label">Tema Warna</span>
                <div class="pondok-segmented" role="group" aria-label="Tema warna">
                    <button type="button" data-pondok-theme="light">Terang</button>
                    <button type="button" data-pondok-theme="dark">Gelap</button>
                    <button type="button" data-pondok-theme="system">Sistem</button>
                </div>
            </div>

            <p id="pondokInstallHint" class="pondok-install-hint">
                Install App tersedia melalui menu browser (Install app / Add to Home Screen).
            </p>
        </div>
    </details>
</div>
