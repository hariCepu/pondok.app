<div class="tamu-preview-shell">
    <div class="tamu-filter-card">
        <div class="tamu-filter-head">
            <div>
                <div class="tamu-filter-kicker">PREVIEW DATA KUNJUNGAN TAMU</div>
                <h2 class="tamu-filter-title">Filter &amp; Cari Data Tamu</h2>
                <p class="tamu-filter-subtitle">Gunakan filter jenis kunjungan, instansi, tanggal, atau pencarian nama untuk menemukan data dengan cepat.</p>
            </div>
            <div class="tamu-filter-count">
                <strong>{{ count($kunjungan) }}</strong>
                <span>Data Ditampilkan</span>
            </div>
        </div>

        <div class="tamu-filter-tabs" role="tablist" aria-label="Filter jenis kunjungan">
            <button type="button" class="tamu-filter-tab {{ $jenisFilter === 'semua' ? 'is-active' : '' }}" wire:click="setJenisFilter('semua')">
                Semua Data
            </button>
            <button type="button" class="tamu-filter-tab {{ $jenisFilter === 'pribadi' ? 'is-active' : '' }}" wire:click="setJenisFilter('pribadi')">
                Tamu Bukan Rombongan
            </button>
            <button type="button" class="tamu-filter-tab {{ $jenisFilter === 'rombongan' ? 'is-active' : '' }}" wire:click="setJenisFilter('rombongan')">
                Tamu Rombongan
            </button>
        </div>

        <div class="tamu-filter-grid">
            <label class="tamu-filter-field is-search">
                <span class="tamu-filter-label">Pencarian</span>
                <input
                    type="search"
                    class="tamu-filter-input"
                    placeholder="Cari nama tamu, ketua rombongan, atau instansi..."
                    wire:model.live.debounce.400ms="searchFilter"
                />
            </label>

            <label class="tamu-filter-field">
                <span class="tamu-filter-label">Instansi / Asal</span>
                <select class="tamu-filter-select" wire:model.live="instansiFilter">
                    <option value="">Semua Instansi</option>
                    @foreach ($instansiOptions as $instansi)
                        <option value="{{ $instansi }}">{{ $instansi }}</option>
                    @endforeach
                </select>
            </label>

            <label class="tamu-filter-field">
                <span class="tamu-filter-label">Tanggal Kunjungan</span>
                <input type="date" class="tamu-filter-input" wire:model.live="tanggalFilter" />
            </label>

            <label class="tamu-filter-field">
                <span class="tamu-filter-label">Urutkan</span>
                <select class="tamu-filter-select" wire:model.live="urutanFilter">
                    <option value="terbaru">Terbaru</option>
                    <option value="terlama">Terlama</option>
                    <option value="nama_asc">Nama A - Z</option>
                    <option value="nama_desc">Nama Z - A</option>
                </select>
            </label>

            <button type="button" class="tamu-filter-reset" wire:click="resetFilters">
                Reset Filter
            </button>
        </div>
    </div>

    @if (count($kunjungan) === 0)
        <div class="tamu-preview-empty">
            <div class="tamu-preview-empty-icon" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
            </div>
            <h3>Data kunjungan tamu tidak ditemukan</h3>
            <p>Coba ubah kata kunci, pilih instansi lain, atau reset filter untuk menampilkan seluruh data.</p>
            <button type="button" class="tamu-filter-reset" wire:click="resetFilters">Tampilkan Semua Data</button>
        </div>
    @else
        <div class="tamu-preview-grid">
            @foreach ($kunjungan as $item)
                <article class="tamu-preview-card {{ $item['jenis_class'] }}" wire:key="{{ $item['kunci'] }}">
                    <div class="tamu-preview-photo">
                        @if ($item['foto_url'])
                            <img src="{{ $item['foto_url'] }}" alt="Foto {{ $item['nama'] }}" loading="lazy" />
                        @else
                            <div class="tamu-preview-photo-placeholder">
                                <span>{{ $item['inisial'] }}</span>
                                <small>Belum ada foto</small>
                            </div>
                        @endif
                    </div>

                    <div class="tamu-preview-body">
                        <div class="tamu-preview-top">
                            <span class="tamu-preview-type {{ $item['jenis_class'] }}">{{ $item['jenis_label'] }}</span>
                            <div class="tamu-preview-badges">
                                @if ($item['status_menginap'])
                                    <span class="tamu-badge is-inap">Menginap</span>
                                @endif
                                <span class="tamu-badge {{ $item['status_class'] }}">{{ $item['status'] }}</span>
                            </div>
                        </div>

                        <h3 class="tamu-preview-name">{{ $item['nama'] }}</h3>
                        @if (filled($item['nama_secondary']))
                            <div class="tamu-preview-sub">{{ $item['nama_secondary'] }}</div>
                        @endif

                        <div class="tamu-preview-summary">
                            <div class="tamu-preview-summary-item">
                                <span>Instansi / Asal</span>
                                <strong>{{ filled($item['instansi']) ? $item['instansi'] : '-' }}</strong>
                            </div>
                            <div class="tamu-preview-summary-item">
                                <span>Kategori Kunjungan</span>
                                <strong>{{ $item['kategori'] ?: '-' }}</strong>
                            </div>
                            <div class="tamu-preview-summary-item">
                                <span>Tanggal</span>
                                <strong>
                                    {{ $item['tanggal_label'] }}
                                    @if (filled($item['jam_label']))
                                        &middot; {{ $item['jam_label'] }}
                                    @endif
                                </strong>
                            </div>
                            <div class="tamu-preview-summary-item">
                                <span>Jumlah</span>
                                <strong>{{ $item['jumlah_label'] }}</strong>
                            </div>
                        </div>

                        @if (! empty($item['details']))
                            <div class="tamu-preview-details">
                                @foreach ($item['details'] as $detail)
                                    <div class="tamu-preview-detail">
                                        <span>{{ $detail['label'] }}</span>
                                        <strong>{{ $detail['value'] }}</strong>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        <div class="tamu-preview-footer">
                            <div class="tamu-preview-qr-wrap">
                                @if ($item['qr_svg'])
                                    <div class="tamu-preview-qr">
                                        {!! $item['qr_svg'] !!}
                                        @if ($item['qr_extra'] > 0)
                                            <span class="tamu-preview-qr-extra">+{{ $item['qr_extra'] }}</span>
                                        @endif
                                    </div>
                                    <div class="tamu-preview-qr-text">
                                        <span>{{ $item['qr_label'] }}</span>
                                        <strong>{{ $item['qrcode'] }}</strong>
                                    </div>
                                @else
                                    <div class="tamu-preview-qr-text">
                                        <span>QR Code</span>
                                        <strong>Tidak tersedia</strong>
                                    </div>
                                @endif
                            </div>

                            <div class="tamu-preview-actions">
                                <a href="{{ $item['view_url'] }}" class="tamu-preview-btn is-primary">Lihat Detail</a>
                                <a href="{{ $item['edit_url'] }}" class="tamu-preview-btn is-soft">Edit</a>
                                @if (filled($item['print_url']))
                                    <a href="{{ $item['print_url'] }}" target="_blank" rel="noopener" class="tamu-preview-btn is-ghost">Cetak ID Card</a>
                                @endif
                                @if ($item['can_delete'])
                                    <button
                                        type="button"
                                        class="tamu-preview-btn is-danger"
                                        wire:click="hapusKunjungan('{{ $item['jenis'] }}', {{ $item['id'] }})"
                                        wire:confirm="Hapus data kunjungan ini? Foto pengunjung juga akan dihapus."
                                    >Hapus</button>
                                @endif
                            </div>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</div>
