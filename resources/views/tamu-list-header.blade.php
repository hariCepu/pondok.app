@include('tamu-theme')

@php
    $totalRombongan = \App\Models\TamuRombongan::count();
    $totalPribadi = \App\Models\Tamu::count();
@endphp

<div class="tamu-hero">
    <div class="tamu-hero-inner">
        <div class="tamu-hero-icon" aria-hidden="true">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" style="width:1.65rem;height:1.65rem;">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
            </svg>
        </div>
        <div>
            <div class="tamu-hero-kicker">PENERIMAAN TAMU</div>
            <h1>Daftar Penerimaan Tamu</h1>
            <p>Kelola data penerimaan tamu rombongan dan pantau data kunjungan tamu pribadi/perorangan yang pernah tercatat.</p>
            <div class="tamu-list-stats">
                <div class="tamu-list-stat">
                    <strong>{{ $totalRombongan }}</strong>
                    <span>Data Rombongan</span>
                </div>
                <div class="tamu-list-stat">
                    <strong>{{ $totalPribadi }}</strong>
                    <span>Data Kunjungan Tamu</span>
                </div>
            </div>
        </div>
    </div>
</div>

@if (filled($headerActions ?? []))
    <div class="tamu-list-actions">
        <x-filament::actions
            :actions="$headerActions"
            :alignment="$headerActionsAlignment ?? null"
        />
    </div>
@endif
