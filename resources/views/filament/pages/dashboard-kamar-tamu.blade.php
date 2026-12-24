<div>
<style>
    .kamar-dash {
        --kd-green-950: #052e16;
        --kd-green-900: #14532d;
        --kd-green-800: #166534;
        --kd-green-700: #15803d;
        --kd-green-600: #16a34a;
        --kd-green-300: #86efac;
        --kd-green-200: #bbf7d0;
        --kd-green-100: #dcfce7;
        --kd-green-50: #ecfdf5;
        display: flex;
        flex-direction: column;
        gap: 1rem;
        width: 100%;
        max-width: 1400px;
        margin-inline: auto;
        color: #0f172a;
    }

    .kamar-dash * {
        box-sizing: border-box;
    }

    .kamar-hero {
        position: relative;
        overflow: hidden;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1.35rem 1.5rem;
        border-radius: 1.25rem;
        border: 1px solid rgba(187, 247, 208, 0.25);
        background: linear-gradient(135deg, #14532d 0%, #166534 55%, #15803d 100%);
        color: #ffffff;
        box-shadow: 0 18px 40px -26px rgba(20, 83, 45, 0.7);
    }

    .kamar-hero::after {
        content: "";
        position: absolute;
        right: -70px;
        top: -110px;
        width: 230px;
        height: 230px;
        border-radius: 9999px;
        background: rgba(255, 255, 255, 0.08);
        pointer-events: none;
    }

    .kamar-hero-content {
        position: relative;
        z-index: 1;
        max-width: 52rem;
    }

    .kamar-hero-kicker {
        font-size: 0.68rem;
        font-weight: 700;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        color: #bbf7d0;
    }

    .kamar-hero h2 {
        margin: 0.25rem 0 0.35rem;
        font-size: clamp(1.25rem, 2.1vw, 1.65rem);
        font-weight: 800;
        line-height: 1.2;
        color: #ffffff;
    }

    .kamar-hero p {
        margin: 0;
        font-size: 0.82rem;
        line-height: 1.5;
        color: rgba(240, 253, 244, 0.88);
    }

    .kamar-hero-actions {
        position: relative;
        z-index: 1;
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
    }

    .kamar-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.35rem;
        padding: 0.58rem 0.9rem;
        border-radius: 0.7rem;
        border: 1px solid transparent;
        font-size: 0.78rem;
        font-weight: 700;
        line-height: 1.2;
        cursor: pointer;
        text-decoration: none;
        transition: transform 0.15s ease, background 0.15s ease, box-shadow 0.15s ease;
    }

    .kamar-btn:hover:not(:disabled) {
        transform: translateY(-1px);
        text-decoration: none;
    }

    .kamar-btn:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }

    .kamar-btn.is-hero {
        border-color: rgba(255, 255, 255, 0.32);
        background: #ffffff;
        color: #14532d;
        box-shadow: 0 8px 18px -12px rgba(0, 0, 0, 0.35);
    }

    .kamar-btn.is-hero:hover {
        background: #f0fdf4;
    }

    .kamar-btn.is-primary {
        border-color: #14532d;
        background: linear-gradient(135deg, #14532d 0%, #166534 100%);
        color: #ffffff;
        box-shadow: 0 8px 18px -12px rgba(20, 83, 45, 0.75);
    }

    .kamar-btn.is-primary:hover {
        background: linear-gradient(135deg, #166534 0%, #15803d 100%);
    }

    .kamar-btn.is-soft {
        border-color: #86efac;
        background: #ecfdf5;
        color: #14532d;
    }

    .kamar-btn.is-soft:hover {
        background: #dcfce7;
    }

    .kamar-btn.is-danger {
        border-color: #fecaca;
        background: #fef2f2;
        color: #b91c1c;
    }

    .kamar-btn.is-danger:hover {
        background: #fee2e2;
    }

    .kamar-btn.is-ghost {
        border-color: #e2e8f0;
        background: #ffffff;
        color: #475569;
    }

    .kamar-btn.is-ghost:hover {
        background: #f8fafc;
    }

    .kamar-stats-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 0.75rem;
    }

    .kamar-stat {
        position: relative;
        overflow: hidden;
        padding: 0.9rem 1rem;
        border-radius: 1.05rem;
        border: 1px solid #86efac;
        background: linear-gradient(180deg, #f7fdf9 0%, #ffffff 100%);
        box-shadow: 0 12px 28px -26px rgba(20, 83, 45, 0.55);
    }

    .kamar-stat::before {
        content: "";
        position: absolute;
        inset: 0 0 auto 0;
        height: 4px;
        background: #15803d;
    }

    .kamar-stat.is-green::before { background: #15803d; }
    .kamar-stat.is-orange::before { background: #ea580c; }
    .kamar-stat.is-red::before { background: #dc2626; }
    .kamar-stat.is-blue::before { background: #2563eb; }
    .kamar-stat.is-teal::before { background: #0d9488; }

    .kamar-stat-label {
        font-size: 0.66rem;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: #64748b;
    }

    .kamar-stat-value {
        margin-top: 0.2rem;
        font-size: 1.55rem;
        font-weight: 800;
        line-height: 1.1;
        color: #14532d;
    }

    .kamar-stat-note {
        margin-top: 0.2rem;
        font-size: 0.68rem;
        color: #64748b;
    }

    .kamar-panel {
        overflow: hidden;
        border-radius: 1.1rem;
        border: 1px solid #86efac;
        background: #f0fdf4;
        box-shadow: 0 14px 34px -28px rgba(20, 83, 45, 0.55);
    }

    .kamar-panel-header {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.65rem;
        padding: 0.8rem 1rem;
        border-bottom: 1px solid #86efac;
        background: #166534;
        color: #ffffff;
    }

    .kamar-panel-title {
        margin: 0;
        font-size: 0.88rem;
        font-weight: 800;
        letter-spacing: 0.03em;
        color: #ffffff;
    }

    .kamar-panel-subtitle {
        margin: 0.15rem 0 0;
        font-size: 0.72rem;
        color: rgba(240, 253, 244, 0.85);
    }

    .kamar-panel-body {
        padding: 0.9rem 1rem 1rem;
    }

    .kamar-panel-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.3rem 0.6rem;
        border-radius: 9999px;
        background: #ecfdf5;
        color: #14532d;
        font-size: 0.7rem;
        font-weight: 700;
    }

    .kamar-filter-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 0.7rem;
        align-items: end;
    }

    .kamar-field {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
        min-width: 0;
    }

    .kamar-field.is-wide {
        grid-column: span 2;
    }

    .kamar-label {
        font-size: 0.68rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: #166534;
    }

    .kamar-input,
    .kamar-select {
        width: 100%;
        min-height: 2.35rem;
        padding: 0.45rem 0.65rem;
        border: 1px solid #86efac;
        border-radius: 0.65rem;
        background: #ffffff;
        color: #14532d;
        font-size: 0.8rem;
        outline: none;
    }

    .kamar-input:focus,
    .kamar-select:focus {
        border-color: #166534;
        box-shadow: 0 0 0 3px rgba(134, 239, 172, 0.35);
    }

    .kamar-filter-actions {
        display: flex;
        gap: 0.5rem;
        justify-content: flex-end;
    }

    .kamar-rooms-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(270px, 1fr));
        gap: 0.85rem;
    }

    .kamar-room-card {
        display: flex;
        flex-direction: column;
        gap: 0.55rem;
        padding: 0.9rem 0.95rem;
        border-radius: 1rem;
        border: 1px solid #bbf7d0;
        background: #ffffff;
        box-shadow: 0 10px 26px -24px rgba(20, 83, 45, 0.45);
    }

    .kamar-room-card.is-green { border-left: 4px solid #15803d; }
    .kamar-room-card.is-orange { border-left: 4px solid #ea580c; }
    .kamar-room-card.is-red { border-left: 4px solid #dc2626; }
    .kamar-room-card.is-blue { border-left: 4px solid #2563eb; }
    .kamar-room-card.is-gray { border-left: 4px solid #94a3b8; }

    .kamar-room-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 0.5rem;
    }

    .kamar-room-name {
        margin: 0;
        font-size: 1rem;
        font-weight: 800;
        color: #14532d;
        overflow-wrap: anywhere;
    }

    .kamar-room-kind {
        margin-top: 0.1rem;
        font-size: 0.7rem;
        color: #64748b;
    }

    .kamar-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.25rem 0.55rem;
        border-radius: 9999px;
        font-size: 0.65rem;
        font-weight: 800;
        white-space: nowrap;
    }

    .kamar-badge.is-green { background: #dcfce7; color: #166534; }
    .kamar-badge.is-orange { background: #ffedd5; color: #9a3412; }
    .kamar-badge.is-red { background: #fee2e2; color: #991b1b; }
    .kamar-badge.is-blue { background: #dbeafe; color: #1d4ed8; }
    .kamar-badge.is-gray { background: #f1f5f9; color: #475569; }

    .kamar-room-details {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.45rem 0.65rem;
    }

    .kamar-room-detail {
        min-width: 0;
    }

    .kamar-room-detail span {
        display: block;
        font-size: 0.6rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: #94a3b8;
    }

    .kamar-room-detail strong {
        display: block;
        font-size: 0.76rem;
        font-weight: 600;
        line-height: 1.35;
        color: #1e293b;
        overflow-wrap: anywhere;
    }

    .kamar-room-detail.is-full {
        grid-column: 1 / -1;
    }

    .kamar-room-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.45rem;
        margin-top: auto;
        padding-top: 0.55rem;
        border-top: 1px solid #dcfce7;
    }

    .kamar-room-actions .kamar-btn {
        flex: 1 1 auto;
    }

    .kamar-muted {
        font-size: 0.7rem;
        color: #64748b;
    }

    .kamar-history-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1rem;
    }

    .kamar-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .kamar-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.76rem;
    }

    .kamar-table th {
        padding: 0.5rem 0.55rem;
        text-align: left;
        font-size: 0.63rem;
        font-weight: 800;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: #166534;
        border-bottom: 1px solid #86efac;
        white-space: nowrap;
    }

    .kamar-table td {
        padding: 0.5rem 0.55rem;
        border-bottom: 1px solid #dcfce7;
        color: #334155;
        vertical-align: top;
    }

    .kamar-table tr:last-child td {
        border-bottom: 0;
    }

    .kamar-empty {
        padding: 1.5rem 1rem;
        border: 1px dashed #86efac;
        border-radius: 0.8rem;
        background: #f7fdf9;
        color: #166534;
        font-size: 0.78rem;
        text-align: center;
    }

    .kamar-modal-backdrop {
        position: fixed;
        inset: 0;
        z-index: 60;
        display: flex;
        align-items: flex-start;
        justify-content: center;
        padding: 1.5rem 1rem;
        overflow-y: auto;
        background: rgba(5, 46, 22, 0.55);
    }

    .kamar-modal {
        width: 100%;
        max-width: 720px;
        margin-block: auto;
        overflow: hidden;
        border-radius: 1.15rem;
        border: 1px solid #86efac;
        background: #ffffff;
        box-shadow: 0 28px 60px -30px rgba(5, 46, 22, 0.7);
    }

    .kamar-modal-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 0.75rem;
        padding: 0.9rem 1.1rem;
        background: #166534;
        color: #ffffff;
    }

    .kamar-modal-title {
        margin: 0;
        font-size: 0.95rem;
        font-weight: 800;
        color: #ffffff;
    }

    .kamar-modal-subtitle {
        margin: 0.15rem 0 0;
        font-size: 0.72rem;
        color: rgba(240, 253, 244, 0.85);
    }

    .kamar-modal-close {
        border: 1px solid rgba(255, 255, 255, 0.35);
        border-radius: 0.55rem;
        background: rgba(255, 255, 255, 0.12);
        color: #ffffff;
        padding: 0.25rem 0.5rem;
        font-size: 0.75rem;
        font-weight: 700;
        cursor: pointer;
    }

    .kamar-modal-body {
        padding: 1rem 1.1rem;
        background: #f7fdf9;
    }

    .kamar-modal-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.75rem;
    }

    .kamar-modal-grid .is-full {
        grid-column: 1 / -1;
    }

    .kamar-info-box {
        padding: 0.65rem 0.75rem;
        border: 1px solid #bbf7d0;
        border-radius: 0.7rem;
        background: #ecfdf5;
        font-size: 0.76rem;
        color: #166534;
        line-height: 1.45;
    }

    .kamar-info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.55rem 0.8rem;
    }

    .kamar-info-item span {
        display: block;
        font-size: 0.62rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: #166534;
        opacity: 0.75;
    }

    .kamar-info-item strong {
        display: block;
        margin-top: 0.1rem;
        font-size: 0.8rem;
        color: #14532d;
        overflow-wrap: anywhere;
    }

    .kamar-error {
        display: block;
        margin-top: 0.2rem;
        font-size: 0.7rem;
        font-weight: 600;
        color: #b91c1c;
    }

    .kamar-modal-footer {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        gap: 0.5rem;
        padding: 0.8rem 1.1rem;
        border-top: 1px solid #dcfce7;
        background: #ffffff;
    }

    @media (max-width: 1150px) {
        .kamar-stats-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .kamar-filter-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .kamar-field.is-wide {
            grid-column: span 3;
        }
    }

    @media (max-width: 767px) {
        .kamar-hero {
            padding: 1.05rem 1rem;
        }

        .kamar-stats-grid {
            grid-template-columns: 1fr;
        }

        .kamar-filter-grid {
            grid-template-columns: 1fr;
        }

        .kamar-field.is-wide {
            grid-column: span 1;
        }

        .kamar-filter-actions {
            justify-content: stretch;
        }

        .kamar-filter-actions .kamar-btn {
            flex: 1 1 auto;
        }

        .kamar-rooms-grid {
            grid-template-columns: 1fr;
        }

        .kamar-room-details {
            grid-template-columns: 1fr;
        }

        .kamar-history-grid {
            grid-template-columns: 1fr;
        }

        .kamar-modal-backdrop {
            padding: 0.75rem;
        }

        .kamar-modal-grid,
        .kamar-info-grid {
            grid-template-columns: 1fr;
        }

        .kamar-modal-footer .kamar-btn {
            flex: 1 1 auto;
        }
    }
</style>

@php
    $data = $this->getData();
@endphp

<div class="kamar-dash">
    <div class="kamar-hero">
        <div class="kamar-hero-content">
            <div class="kamar-hero-kicker">PENGUNJUNG &amp; AKOMODASI</div>
            <h2>Dashboard Check-In &amp; Check-Out Kamar Tamu</h2>
            <p>Pantau ketersediaan kamar, kelola check-in dan check-out tamu, serta lihat riwayat transaksi kamar secara terpusat.</p>
        </div>
        <div class="kamar-hero-actions">
            <button type="button" class="kamar-btn is-hero" wire:click="openCheckInModal()">+ Check-In Tamu</button>
        </div>
    </div>

    <div class="kamar-stats-grid">
        <div class="kamar-stat is-teal">
            <div class="kamar-stat-label">Total Kamar</div>
            <div class="kamar-stat-value">{{ $data['totalKamar'] }}</div>
            <div class="kamar-stat-note">Seluruh kamar terdaftar</div>
        </div>
        <div class="kamar-stat is-green">
            <div class="kamar-stat-label">Kamar Tersedia</div>
            <div class="kamar-stat-value">{{ $data['kamarTersedia'] }}</div>
            <div class="kamar-stat-note">Ready / Sudah Dibersihkan</div>
        </div>
        <div class="kamar-stat is-orange">
            <div class="kamar-stat-label">Kamar Terisi</div>
            <div class="kamar-stat-value">{{ $data['kamarTerisi'] }}</div>
            <div class="kamar-stat-note">Status master: Ada Tamu</div>
        </div>
        <div class="kamar-stat is-blue">
            <div class="kamar-stat-label">Kamar Belum Ready</div>
            <div class="kamar-stat-value">{{ $data['kamarBelumReady'] }}</div>
            <div class="kamar-stat-note">Status master: Belum Dibersihkan</div>
        </div>
        <div class="kamar-stat is-red">
            <div class="kamar-stat-label">Kamar Dalam Perawatan</div>
            <div class="kamar-stat-value">{{ $data['kamarPerawatan'] }}</div>
            <div class="kamar-stat-note">
                Status master: Perawatan
                @if (! $data['hasPerawatanStatus'])
                    (belum ada di master)
                @endif
            </div>
        </div>
        <div class="kamar-stat is-blue">
            <div class="kamar-stat-label">Total Check-In Hari Ini</div>
            <div class="kamar-stat-value">{{ $data['checkinHariIni'] }}</div>
            <div class="kamar-stat-note">{{ now()->translatedFormat('d M Y') }}</div>
        </div>
        <div class="kamar-stat is-blue">
            <div class="kamar-stat-label">Total Check-Out Hari Ini</div>
            <div class="kamar-stat-value">{{ $data['checkoutHariIni'] }}</div>
            <div class="kamar-stat-note">{{ now()->translatedFormat('d M Y') }}</div>
        </div>
    </div>

    <div class="kamar-panel">
        <div class="kamar-panel-header">
            <div>
                <h3 class="kamar-panel-title">FILTER &amp; PENCARIAN KAMAR</h3>
                <p class="kamar-panel-subtitle">Kombinasikan filter untuk menemukan kamar dan penghuni.</p>
            </div>
            <span class="kamar-panel-badge">{{ $data['kamar']->count() }} Kamar Ditampilkan</span>
        </div>
        <div class="kamar-panel-body">
            <div class="kamar-filter-grid">
                <label class="kamar-field">
                    <span class="kamar-label">Status Kamar</span>
                    <select class="kamar-select" wire:model.live="filterStatus">
                        <option value="">Semua Status</option>
                        @foreach ($data['statusKamarList'] as $status)
                            <option value="{{ $status->id }}">{{ $status->nama }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="kamar-field">
                    <span class="kamar-label">Jenis Kamar</span>
                    <select class="kamar-select" wire:model.live="filterJenisKamar">
                        <option value="">Semua Jenis Kamar</option>
                        @foreach ($data['kamarList'] as $kamar)
                            <option value="{{ $kamar->id }}">{{ $kamar->nama_kamar }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="kamar-field">
                    <span class="kamar-label">Tipe Kamar</span>
                    <select class="kamar-select" wire:model.live="filterTipeKamar">
                        <option value="">Semua Tipe Kamar</option>
                        @foreach ($data['tipeKamarList'] as $tipe)
                            <option value="{{ $tipe->id }}">{{ $tipe->nama }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="kamar-field">
                    <span class="kamar-label">Kategori Tamu</span>
                    <select class="kamar-select" wire:model.live="filterKategoriTamu">
                        <option value="">Semua Kategori Tamu</option>
                        @foreach ($data['kategoriTamuList'] as $kategori)
                            <option value="{{ $kategori->id }}">{{ $kategori->nama }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="kamar-field">
                    <span class="kamar-label">Tanggal Check-In</span>
                    <input type="date" class="kamar-input" wire:model.live="filterTanggalCheckin">
                </label>
                <label class="kamar-field">
                    <span class="kamar-label">Tanggal Check-Out</span>
                    <input type="date" class="kamar-input" wire:model.live="filterTanggalCheckout">
                </label>
                <label class="kamar-field is-wide">
                    <span class="kamar-label">Cari Nomor Kamar / Nama Tamu</span>
                    <input type="search" class="kamar-input" placeholder="Cari nomor kamar atau nama tamu..." wire:model.live.debounce.300ms="search">
                </label>
                <div class="kamar-filter-actions">
                    <button type="button" class="kamar-btn is-soft" wire:click="resetFilters">Reset Filter</button>
                </div>
            </div>
        </div>
    </div>

    <div class="kamar-panel">
        <div class="kamar-panel-header">
            <div>
                <h3 class="kamar-panel-title">PANEL STATUS KAMAR</h3>
                <p class="kamar-panel-subtitle">Pantau status, penghuni, dan jadwal check-out setiap kamar.</p>
            </div>
            <span class="kamar-panel-badge">{{ $data['kamar']->count() }} Kamar</span>
        </div>
        <div class="kamar-panel-body">
            @if ($data['kamar']->isEmpty())
                <div class="kamar-empty">Tidak ada kamar yang sesuai dengan filter.</div>
            @else
                <div class="kamar-rooms-grid">
                    @foreach ($data['kamar'] as $kamar)
                        @php
                            $aktif = $data['aktifTransaksi']->get($kamar->id);
                            $statusNama = $kamar->statusKamar?->nama ?? 'Tanpa Status';
                            $statusClass = $this->statusClass($kamar->statusKamar?->nama);
                        @endphp
                        <article class="kamar-room-card {{ $statusClass }}" wire:key="kamar-{{ $kamar->id }}">
                            <div class="kamar-room-top">
                                <div>
                                    <h4 class="kamar-room-name">{{ $kamar->nama_kamar }}</h4>
                                    <div class="kamar-room-kind">Jenis Kamar: {{ $kamar->nama_kamar }}</div>
                                </div>
                                <span class="kamar-badge {{ $statusClass }}">{{ $statusNama }}</span>
                            </div>

                            <div class="kamar-room-details">
                                <div class="kamar-room-detail">
                                    <span>Nomor Kamar</span>
                                    <strong>{{ $kamar->nama_kamar }}</strong>
                                </div>
                                <div class="kamar-room-detail">
                                    <span>Tipe Kamar</span>
                                    <strong>{{ $kamar->tipeKamar?->nama ?? '-' }}</strong>
                                </div>
                                <div class="kamar-room-detail">
                                    <span>Kategori Tamu</span>
                                    <strong>{{ $aktif?->kategoriTamu?->nama ?? '-' }}</strong>
                                </div>
                                <div class="kamar-room-detail">
                                    <span>Nama Tamu</span>
                                    <strong>{{ $aktif?->nama_tamu ?? '-' }}</strong>
                                </div>
                                <div class="kamar-room-detail">
                                    <span>Tanggal Check-In</span>
                                    <strong>{{ $aktif?->tanggal_checkin?->format('d M Y') ?? '-' }}</strong>
                                </div>
                                <div class="kamar-room-detail">
                                    <span>Rencana Check-Out</span>
                                    <strong>{{ $aktif?->tanggal_rencana_checkout?->format('d M Y') ?? '-' }}</strong>
                                </div>
                            </div>

                            <div class="kamar-room-actions">
                                @if ($aktif)
                                    <button type="button" class="kamar-btn is-danger" wire:click="openCheckOutModal({{ $aktif->id }})">Check-Out</button>
                                @elseif ($this->isStatusReady($kamar->statusKamar?->nama))
                                    <button type="button" class="kamar-btn is-primary" wire:click="openCheckInModal({{ $kamar->id }})">Check-In</button>
                                @else
                                    <span class="kamar-muted">Kamar berstatus {{ $statusNama }} tidak dapat di-check-in.</span>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <div class="kamar-history-grid">
        <div class="kamar-panel">
            <div class="kamar-panel-header">
                <div>
                    <h3 class="kamar-panel-title">RIWAYAT CHECK-IN</h3>
                    <p class="kamar-panel-subtitle">Daftar transaksi check-in terbaru.</p>
                </div>
                <span class="kamar-panel-badge">{{ $data['riwayatCheckin']->count() }} Transaksi</span>
            </div>
            <div class="kamar-panel-body">
                @if ($data['riwayatCheckin']->isEmpty())
                    <div class="kamar-empty">Belum ada transaksi check-in.</div>
                @else
                    <div class="kamar-table-wrap">
                        <table class="kamar-table">
                            <thead>
                                <tr>
                                    <th>Nama Tamu</th>
                                    <th>Kamar</th>
                                    <th>Tanggal Check-In</th>
                                    <th>Petugas</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data['riwayatCheckin'] as $riwayat)
                                    <tr wire:key="ci-{{ $riwayat->id }}">
                                        <td>{{ $riwayat->nama_tamu }}</td>
                                        <td>{{ $riwayat->nama_kamar }}</td>
                                        <td>{{ $riwayat->tanggal_checkin?->format('d M Y') ?? '-' }}</td>
                                        <td>{{ $riwayat->petugasCheckin?->name ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <div class="kamar-panel">
            <div class="kamar-panel-header">
                <div>
                    <h3 class="kamar-panel-title">RIWAYAT CHECK-OUT</h3>
                    <p class="kamar-panel-subtitle">Daftar transaksi check-out terbaru.</p>
                </div>
                <span class="kamar-panel-badge">{{ $data['riwayatCheckout']->count() }} Transaksi</span>
            </div>
            <div class="kamar-panel-body">
                @if ($data['riwayatCheckout']->isEmpty())
                    <div class="kamar-empty">Belum ada transaksi check-out.</div>
                @else
                    <div class="kamar-table-wrap">
                        <table class="kamar-table">
                            <thead>
                                <tr>
                                    <th>Nama Tamu</th>
                                    <th>Kamar</th>
                                    <th>Tanggal Check-Out</th>
                                    <th>Lama</th>
                                    <th>Petugas</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data['riwayatCheckout'] as $riwayat)
                                    <tr wire:key="co-{{ $riwayat->id }}">
                                        <td>{{ $riwayat->nama_tamu }}</td>
                                        <td>{{ $riwayat->nama_kamar }}</td>
                                        <td>{{ $riwayat->tanggal_checkout?->format('d M Y') ?? '-' }}</td>
                                        <td>{{ $riwayat->lama_menginap ?? 0 }} hari</td>
                                        <td>{{ $riwayat->petugasCheckout?->name ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    @if ($showCheckInModal)
        <div class="kamar-modal-backdrop" wire:click.self="closeCheckInModal">
            <div class="kamar-modal" role="dialog" aria-modal="true">
                <div class="kamar-modal-header">
                    <div>
                        <h3 class="kamar-modal-title">FORM CHECK-IN KAMAR TAMU</h3>
                        <p class="kamar-modal-subtitle">Lengkapi data kamar, tamu, dan jadwal menginap.</p>
                    </div>
                    <button type="button" class="kamar-modal-close" wire:click="closeCheckInModal">Tutup</button>
                </div>

                <form wire:submit.prevent="submitCheckIn">
                    <div class="kamar-modal-body">
                        <div class="kamar-modal-grid">
                            <label class="kamar-field">
                                <span class="kamar-label">Pilih Kamar</span>
                                <select class="kamar-select" wire:model.live="kamar_id">
                                    <option value="">Pilih kamar...</option>
                                    @foreach ($data['kamarList'] as $kamar)
                                        <option value="{{ $kamar->id }}" @disabled(! $this->isStatusReady($kamar->statusKamar?->nama))>{{ $kamar->nama_kamar }} — {{ $kamar->statusKamar?->nama ?? 'Tanpa Status' }}</option>
                                    @endforeach
                                </select>
                                @error('kamar_id') <span class="kamar-error">{{ $message }}</span> @enderror
                            </label>

                            <label class="kamar-field">
                                <span class="kamar-label">Jenis Kamar</span>
                                <select class="kamar-select" wire:model.live="jenis_kamar_id">
                                    <option value="">Pilih jenis kamar...</option>
                                    @foreach ($data['kamarList'] as $kamar)
                                        <option value="{{ $kamar->id }}">{{ $kamar->nama_kamar }}</option>
                                    @endforeach
                                </select>
                                @error('jenis_kamar_id') <span class="kamar-error">{{ $message }}</span> @enderror
                            </label>

                            <label class="kamar-field">
                                <span class="kamar-label">Tipe Kamar</span>
                                <select class="kamar-select" wire:model.live="tipe_kamar_id">
                                    <option value="">Pilih tipe kamar...</option>
                                    @foreach ($data['tipeKamarList'] as $tipe)
                                        <option value="{{ $tipe->id }}">{{ $tipe->nama }}</option>
                                    @endforeach
                                </select>
                                @error('tipe_kamar_id') <span class="kamar-error">{{ $message }}</span> @enderror
                            </label>

                            <label class="kamar-field">
                                <span class="kamar-label">Kategori Tamu</span>
                                <select class="kamar-select" wire:model.live="kategori_tamu_id">
                                    <option value="">Pilih kategori tamu...</option>
                                    @foreach ($data['kategoriTamuList'] as $kategori)
                                        <option value="{{ $kategori->id }}">{{ $kategori->nama }}</option>
                                    @endforeach
                                </select>
                                @error('kategori_tamu_id') <span class="kamar-error">{{ $message }}</span> @enderror
                            </label>

                            <label class="kamar-field">
                                <span class="kamar-label">Jenis Tamu</span>
                                <select class="kamar-select" wire:model.live="jenis_tamu">
                                    <option value="pribadi">Tamu Pribadi / Perorangan</option>
                                    <option value="rombongan">Tamu Rombongan</option>
                                </select>
                                @error('jenis_tamu') <span class="kamar-error">{{ $message }}</span> @enderror
                            </label>

                            <label class="kamar-field">
                                <span class="kamar-label">Cari Tamu</span>
                                <input type="search" class="kamar-input" placeholder="Ketik nama tamu..." wire:model.live.debounce.300ms="cariTamu">
                            </label>

                            @if ($jenis_tamu === 'pribadi')
                                <label class="kamar-field is-full">
                                    <span class="kamar-label">Pilih Tamu</span>
                                    <select class="kamar-select" wire:model.live="tamu_id">
                                        <option value="">Pilih tamu...</option>
                                        @foreach ($data['tamuOptions'] as $tamu)
                                            <option value="{{ $tamu->id }}">{{ $tamu->nama_tamu }}@if ($tamu->asal) — {{ $tamu->asal }}@endif</option>
                                        @endforeach
                                    </select>
                                    @if ($data['tamuOptions']->isEmpty())
                                        <span class="kamar-muted">Belum ada data tamu yang cocok. Tambahkan melalui menu Penerimaan Tamu.</span>
                                    @endif
                                    @error('tamu_id') <span class="kamar-error">{{ $message }}</span> @enderror
                                </label>
                            @else
                                <label class="kamar-field is-full">
                                    <span class="kamar-label">Pilih Tamu Rombongan</span>
                                    <select class="kamar-select" wire:model.live="tamu_rombongan_id">
                                        <option value="">Pilih rombongan...</option>
                                        @foreach ($data['romOptions'] as $rom)
                                            <option value="{{ $rom->id }}">{{ $rom->nama_rombongan }}@if ($rom->ketua_rombongan) — {{ $rom->ketua_rombongan }}@endif</option>
                                        @endforeach
                                    </select>
                                    @if ($data['romOptions']->isEmpty())
                                        <span class="kamar-muted">Belum ada data rombongan yang cocok. Tambahkan melalui menu Penerimaan Tamu.</span>
                                    @endif
                                    @error('tamu_rombongan_id') <span class="kamar-error">{{ $message }}</span> @enderror
                                </label>
                            @endif

                            <label class="kamar-field">
                                <span class="kamar-label">Tanggal Check-In</span>
                                <input type="date" class="kamar-input" wire:model.live="tanggal_checkin">
                                @error('tanggal_checkin') <span class="kamar-error">{{ $message }}</span> @enderror
                            </label>

                            <label class="kamar-field">
                                <span class="kamar-label">Tanggal Rencana Check-Out</span>
                                <input type="date" class="kamar-input" wire:model.live="tanggal_rencana_checkout" min="{{ $tanggal_checkin }}">
                                @error('tanggal_rencana_checkout') <span class="kamar-error">{{ $message }}</span> @enderror
                            </label>

                            <label class="kamar-field">
                                <span class="kamar-label">Jumlah Penghuni</span>
                                <input type="number" class="kamar-input" min="1" wire:model="jumlah_penghuni">
                                @error('jumlah_penghuni') <span class="kamar-error">{{ $message }}</span> @enderror
                            </label>

                            <label class="kamar-field">
                                <span class="kamar-label">Keterangan</span>
                                <textarea class="kamar-input" rows="2" wire:model="keterangan" placeholder="Keterangan tambahan (opsional)"></textarea>
                                @error('keterangan') <span class="kamar-error">{{ $message }}</span> @enderror
                            </label>
                        </div>
                    </div>
                    <div class="kamar-modal-footer">
                        <button type="button" class="kamar-btn is-ghost" wire:click="closeCheckInModal">Batal</button>
                        <button type="submit" class="kamar-btn is-primary" wire:loading.attr="disabled" wire:target="submitCheckIn">Simpan Check-In</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    @if ($showCheckOutModal)
        @php $checkoutTransaksi = $data['checkoutTransaksi']; @endphp
        <div class="kamar-modal-backdrop" wire:click.self="closeCheckOutModal">
            <div class="kamar-modal" role="dialog" aria-modal="true">
                <div class="kamar-modal-header">
                    <div>
                        <h3 class="kamar-modal-title">FORM CHECK-OUT KAMAR TAMU</h3>
                        <p class="kamar-modal-subtitle">Konfirmasi check-out dan simpan riwayat transaksi.</p>
                    </div>
                    <button type="button" class="kamar-modal-close" wire:click="closeCheckOutModal">Tutup</button>
                </div>

                @if ($checkoutTransaksi)
                    <form wire:submit.prevent="submitCheckOut">
                        <div class="kamar-modal-body">
                            <div class="kamar-info-box" style="margin-bottom: 0.8rem;">
                                <div class="kamar-info-grid">
                                    <div class="kamar-info-item">
                                        <span>Nomor Kamar</span>
                                        <strong>{{ $checkoutTransaksi->nama_kamar }}</strong>
                                    </div>
                                    <div class="kamar-info-item">
                                        <span>Nama Tamu</span>
                                        <strong>{{ $checkoutTransaksi->nama_tamu }}</strong>
                                    </div>
                                    <div class="kamar-info-item">
                                        <span>Tanggal Check-In</span>
                                        <strong>{{ $checkoutTransaksi->tanggal_checkin?->format('d M Y') ?? '-' }}</strong>
                                    </div>
                                    <div class="kamar-info-item">
                                        <span>Kategori Tamu</span>
                                        <strong>{{ $checkoutTransaksi->kategoriTamu?->nama ?? '-' }}</strong>
                                    </div>
                                </div>
                            </div>

                            <div class="kamar-modal-grid">
                                <label class="kamar-field">
                                    <span class="kamar-label">Tanggal Check-Out</span>
                                    <input type="date" class="kamar-input" wire:model.live="tanggal_checkout" min="{{ $checkoutTransaksi->tanggal_checkin?->format('Y-m-d') }}">
                                    @error('tanggal_checkout') <span class="kamar-error">{{ $message }}</span> @enderror
                                </label>
                                <label class="kamar-field">
                                    <span class="kamar-label">Lama Menginap</span>
                                    <input type="text" class="kamar-input" value="{{ $data['checkoutLama'] ?? 0 }} hari" readonly>
                                </label>
                                <label class="kamar-field is-full">
                                    <span class="kamar-label">Keterangan</span>
                                    <textarea class="kamar-input" rows="3" wire:model="keterangan_checkout" placeholder="Keterangan check-out (opsional)">{{ $checkoutTransaksi->keterangan }}</textarea>
                                    @error('keterangan_checkout') <span class="kamar-error">{{ $message }}</span> @enderror
                                </label>
                            </div>
                            @error('checkout_transaksi_id') <span class="kamar-error">{{ $message }}</span> @enderror
                        </div>
                        <div class="kamar-modal-footer">
                            <button type="button" class="kamar-btn is-ghost" wire:click="closeCheckOutModal">Batal</button>
                            <button type="submit" class="kamar-btn is-danger" wire:loading.attr="disabled" wire:target="submitCheckOut">Konfirmasi Check-Out</button>
                        </div>
                    </form>
                @else
                    <div class="kamar-modal-body">
                        <div class="kamar-empty">Transaksi check-in aktif tidak ditemukan.</div>
                    </div>
                @endif
            </div>
        </div>
    @endif
</div>
</div>
