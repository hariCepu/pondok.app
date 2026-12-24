@php
    $overview = $overview ?? [];
    $greeting = $overview['greeting'] ?? 'Selamat datang';
    $userName = $overview['userName'] ?? 'Pengguna';
    $role = $overview['role'] ?? 'Pengguna';
    $appName = $overview['appName'] ?? config('app.name');
    $date = $overview['date'] ?? now()->translatedFormat('l, d F Y');
    $logoUrl = $overview['logoUrl'] ?? asset('icons/icon-192.png');
    $quickActions = $overview['quickActions'] ?? [];
    $stats = $overview['stats'] ?? [];
@endphp

<section class="pondok-hero" aria-label="Ringkasan dashboard">
    <div class="pondok-hero-top">
        <div class="pondok-hero-identity">
            <img src="{{ $logoUrl }}" alt="Logo {{ $appName }}" class="pondok-hero-logo" width="64" height="64">
            <div class="pondok-hero-copy">
                <span class="pondok-hero-kicker">Sistem Informasi Pondok</span>
                <h2 class="pondok-hero-title">{{ $greeting }}, {{ $userName }}</h2>
                <p class="pondok-hero-meta">
                    <span>{{ $role }}</span>
                    <span class="pondok-hero-dot" aria-hidden="true"></span>
                    <span>{{ $date }}</span>
                </p>
            </div>
        </div>

        @if ($quickActions !== [])
            <div class="pondok-hero-actions" aria-label="Akses cepat">
                @foreach ($quickActions as $action)
                    <a href="{{ $action['url'] }}" class="pondok-quick-action is-{{ $action['variant'] ?? 'light' }}">
                        <span class="pondok-quick-action-icon" aria-hidden="true">
                            @switch($action['icon'] ?? '')
                                @case('user-plus')
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z"/></svg>
                                    @break
                                @case('users')
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z"/></svg>
                                    @break
                                @case('qr')
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5ZM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5ZM6.75 6.75h.75v.75h-.75v-.75ZM6.75 16.5h.75v.75h-.75v-.75ZM16.5 6.75h.75v.75h-.75v-.75ZM13.5 13.5h.75v.75h-.75v-.75ZM13.5 19.5h.75v.75h-.75v-.75ZM19.5 13.5h.75v.75h-.75v-.75ZM19.5 19.5h.75v.75h-.75v-.75ZM16.5 16.5h.75v.75h-.75v-.75Z"/></svg>
                                    @break
                                @case('bed')
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12v8.25m0-8.25h19.5M2.25 12V7.5m19.5 4.5v8.25m0-8.25V7.5m0 4.5H2.25m4.5 0V9a1.5 1.5 0 0 1 1.5-1.5h3A1.5 1.5 0 0 1 12.75 9v3m-6 0V9m12 3v-1.5a1.5 1.5 0 0 0-1.5-1.5h-3a1.5 1.5 0 0 0-1.5 1.5V12"/></svg>
                                    @break
                                @default
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z"/></svg>
                            @endswitch
                        </span>
                        <span class="pondok-quick-action-text">
                            <strong>{{ $action['label'] }}</strong>
                            <small>{{ $action['description'] }}</small>
                        </span>
                    </a>
                @endforeach
            </div>
        @endif
    </div>

    @if ($stats !== [])
        <div class="pondok-hero-stats" aria-label="Statistik ringkas">
            @foreach ($stats as $stat)
                <div class="pondok-hero-stat is-{{ $stat['tone'] ?? 'green' }}">
                    <span class="pondok-hero-stat-icon" aria-hidden="true">
                        @switch($stat['icon'] ?? '')
                            @case('home')
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/></svg>
                                @break
                            @case('group')
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z"/></svg>
                                @break
                            @case('bed')
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12v8.25m0-8.25h19.5M2.25 12V7.5m19.5 4.5v8.25m0-8.25V7.5m0 4.5H2.25m4.5 0V9a1.5 1.5 0 0 1 1.5-1.5h3A1.5 1.5 0 0 1 12.75 9v3m-6 0V9m12 3v-1.5a1.5 1.5 0 0 0-1.5-1.5h-3a1.5 1.5 0 0 0-1.5 1.5V12"/></svg>
                                @break
                            @default
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z"/></svg>
                        @endswitch
                    </span>
                    <span class="pondok-hero-stat-copy">
                        <span class="pondok-hero-stat-label">{{ $stat['label'] }}</span>
                        <strong class="pondok-hero-stat-value">{{ number_format((int) ($stat['value'] ?? 0), 0, ',', '.') }}</strong>
                        <small class="pondok-hero-stat-hint">{{ $stat['hint'] ?? '' }}</small>
                    </span>
                </div>
            @endforeach
        </div>
    @endif
</section>
