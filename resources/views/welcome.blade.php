<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $siteTitle }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz@14..32&family=Poppins&family=Roboto&family=Open+Sans&family=Montserrat&family=Lato&family=Nunito&family=Raleway&family=Merriweather&display=swap" rel="stylesheet">
    <style>
        body {
            background: {{ $bgColor }};
            min-height: 100vh;
            font-family: {{ $fontFamily }};
        }
        .bg-image-layer {
            position: fixed;
            inset: 0;
            z-index: -2;
            background-image: url('{{ $bgImage }}');
            background-color: {{ $bgColor }};
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
        .bg-overlay-layer {
            position: fixed;
            inset: 0;
            z-index: -1;
            background: rgba(0, 0, 0, {{ $bgOverlay }});
        }
        .glass-card {
            position: relative;
            background: {{ $cardBgColor }};
            backdrop-filter: blur(20px);
            border: none;
            border-radius: 16px;
            transform-style: preserve-3d;
            transition: transform 0.15s ease-out, box-shadow 0.3s ease;
            will-change: transform;
            overflow: hidden;
        }
        .glass-card::before {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 16px;
            padding: 3px;
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40"><g fill="none" stroke-width="1.6"><path stroke="%23b7212c" d="M20 4 L28 20 L20 36 L12 20 Z"/><path stroke="%23e3a008" d="M20 10 L24 20 L20 30 L16 20 Z"/><circle cx="20" cy="20" r="2.2" fill="%23f5f2e9"/><path stroke="%231b3a2f" d="M6 6 v6 M34 6 v6 M6 34 v-6 M34 34 v-6"/><circle cx="6" cy="6" r="1.6" fill="%23b2532c"/><circle cx="34" cy="34" r="1.6" fill="%23b2532c"/><circle cx="6" cy="34" r="1.6" fill="%231b3a2f"/><circle cx="34" cy="6" r="1.6" fill="%231b3a2f"/></g></svg>');
            background-repeat: repeat;
            background-size: 40px 40px;
            -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            mask-composite: exclude;
            opacity: 1;
            pointer-events: none;
        }
        .glass-card::after {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 16px;
            background: radial-gradient(600px circle at var(--mx, 50%) var(--my, 50%), rgba(255,255,255,0.14), transparent 45%);
            opacity: 0;
            transition: opacity 0.3s ease;
            pointer-events: none;
        }
        .glass-card:hover {
            transform: perspective(900px) rotateX(var(--rx, 0deg)) rotateY(var(--ry, 0deg)) translateY(-4px);
            box-shadow:
                0 25px 50px rgba(0, 0, 0, 0.35),
                0 0 25px rgba(139, 92, 246, 0.25);
        }
        .glass-card:hover::before {
            opacity: 1;
        }
        .glass-card:hover::after {
            opacity: 1;
        }
        .glass-card > * {
            position: relative;
            z-index: 1;
        }
        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }
        @media (max-width: 640px) {
            .stat-icon {
                width: 40px;
                height: 40px;
                font-size: 18px;
                border-radius: 10px;
            }
        }
        .chart-container {
            position: relative;
            height: 220px;
            width: 100%;
        }
        .glow-line {
            height: 3px;
            width: 60px;
            border-radius: 2px;
            background: linear-gradient(90deg, #3b82f6, #8b5cf6);
        }

        .running-text-wrap {
            height: 200px;
            overflow: hidden;
            position: relative;
        }
        @media (max-width: 640px) {
            .running-text-wrap {
                height: 80px;
            }
        }
        .running-text-inner {
            animation: scrollUp 20s linear infinite;
        }
        .running-text-wrap:hover .running-text-inner {
            animation-play-state: paused;
        }
        @keyframes scrollUp {
            0% { transform: translateY(100%); }
            100% { transform: translateY(-100%); }
        }

        .video-container {
            position: relative;
            padding-bottom: 56.25%;
            height: 0;
            overflow: hidden;
            border-radius: 16px;
        }
        .video-container iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border-radius: 16px;
        }

        @keyframes ticker {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
    </style>
</head>
<body class="text-white">
    @if ($bgImage)
        <div class="bg-image-layer"></div>
        <div class="bg-overlay-layer"></div>
    @endif
    <div class="max-w-7xl 2xl:max-w-full mx-auto px-3 sm:px-6 lg:px-8 2xl:px-16 py-3 sm:py-8">
        <div class="flex flex-col sm:flex-row items-center justify-between gap-2 sm:gap-4 mb-3 sm:mb-10">
            <div class="flex flex-col sm:flex-row items-center gap-2 sm:gap-4 text-center sm:text-left">
                @if ($logoUrl)
                    <img src="{{ $logoUrl }}" alt="Logo" style="width: {{ $logoSize }}px; height: auto;" class="object-contain max-w-[40px] sm:max-w-none">
                @endif
                <div>
                    <h1 class="text-lg sm:text-2xl md:text-3xl font-bold tracking-tight">{{ $siteTitle }}</h1>
                    <p style="color: {{ $subtitleColor }}; font-size: {{ $subtitleSize }}px; font-family: {{ $subtitleFont }};" class="mt-0 sm:mt-1 font-semibold tracking-wide">{{ $subtitleText }}</p>
                </div>
            </div>
            <div class="flex items-center gap-2 sm:gap-3 text-center sm:text-right">
                <div class="text-center sm:text-right">
                    <p style="color: {{ $datetimeColor }}; font-size: {{ $datetimeSize }}px; font-family: {{ $datetimeFont }};">{{ now()->format('l, d F Y') }}</p>
                    <p style="color: {{ $timeColor }}; font-size: {{ $timeSize }}px; font-family: {{ $timeFont }};">{{ now()->format('H:i') }} WIB</p>
                </div>
                <a href="{{ url('/pengaturan') }}"
                   class="shrink-0 inline-flex items-center gap-1.5 px-3 py-2 rounded-full glass-card text-gray-300 hover:text-white transition"
                   title="Pengaturan Tampilan">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span class="hidden sm:inline text-xs font-medium">Pengaturan</span>
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-3 sm:gap-6">

            @if ($youtubeUrl)
            <div class="glass-card p-3 sm:p-4">
                <div class="flex items-center gap-2 sm:gap-3 mb-2 sm:mb-3">
                    <div class="glow-line !w-8 sm:!w-[60px]"></div>
                    <h2 style="color: {{ $sectionTitleColor }}; font-size: {{ $sectionTitleSize }}px;" class="font-semibold text-sm sm:text-base">Video Profil</h2>
                </div>
                <div class="video-container">
                    @php
                        preg_match('/(?:youtu\.be\/|v\/|embed\/|watch\?v=|\&v=)([^#\&\?]+)/', $youtubeUrl, $matches);
                        $vid = $matches[1] ?? '';
                    @endphp
                    @if ($vid)
                    <iframe src="https://www.youtube.com/embed/{{ $vid }}?autoplay=1&mute=1&loop=1&playlist={{ $vid }}&rel=0"
                        frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        allowfullscreen>
                    </iframe>
                    @else
                    <div class="flex items-center justify-center h-full bg-white/5 rounded-xl text-gray-400 text-sm">
                        URL YouTube tidak valid
                    </div>
                    @endif
                </div>
            </div>
            @endif

            @if ($runningText)
            <div class="glass-card p-3 sm:p-4">
                <div class="flex items-center gap-2 sm:gap-3 mb-2 sm:mb-3">
                    <div class="glow-line !w-8 sm:!w-[60px]"></div>
                    <h2 style="color: {{ $sectionTitleColor }}; font-size: {{ $sectionTitleSize }}px;" class="font-semibold text-sm sm:text-base">Informasi</h2>
                </div>
                <div class="running-text-wrap rounded-xl bg-white/5 p-3 sm:p-4">
                    <div class="running-text-inner leading-relaxed whitespace-pre-line" style="color: {{ $runningTextColor }}; font-size: {{ $runningTextSize }}px; font-family: {{ $runningTextFont }};">
                        {{ $runningText }}
                    </div>
                </div>
            </div>
            @endif

            @if (!empty($galleryImages))
            <div class="glass-card p-3 sm:p-4">
                <div class="flex items-center gap-2 sm:gap-3 mb-2 sm:mb-3">
                    <div class="glow-line !w-8 sm:!w-[60px]"></div>
                    <h2 style="color: {{ $sectionTitleColor }}; font-size: {{ $sectionTitleSize }}px;" class="font-semibold text-sm sm:text-base">Galeri Kegiatan</h2>
                </div>
                <div class="relative overflow-hidden rounded-xl" style="height: 400px;">
                    @foreach ($galleryImages as $idx => $img)
                    <div class="gallery-slide absolute inset-0 transition-opacity duration-700 {{ $idx === 0 ? 'opacity-100' : 'opacity-0' }}">
                        <img src="{{ $img }}" alt="Galeri {{ $idx + 1 }}" class="w-full h-full object-cover rounded-xl">
                    </div>
                    @endforeach
                    <button onclick="prevSlide()" class="absolute left-2 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-black/40 text-white flex items-center justify-center hover:bg-black/60 transition text-sm">&lsaquo;</button>
                    <button onclick="nextSlide()" class="absolute right-2 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-black/40 text-white flex items-center justify-center hover:bg-black/60 transition text-sm">&rsaquo;</button>
                    <div class="absolute bottom-2 left-1/2 -translate-x-1/2 flex gap-1.5">
                        @foreach ($galleryImages as $idx => $img)
                        <span class="gallery-dot w-2 h-2 rounded-full bg-white/50 cursor-pointer {{ $idx === 0 ? 'bg-white' : '' }}" data-index="{{ $idx }}"></span>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            <div class="glass-card p-3 sm:p-4">
                <div class="flex items-center gap-3 sm:gap-4">
                    <div class="stat-icon bg-emerald-500/20 text-emerald-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 sm:h-6 sm:w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    </div>
                    <div>
                        <p style="color: {{ $statLabelColor }}; font-size: {{ $statLabelSize }}px; font-family: {{ $statLabelFont }};" class="font-medium text-xs sm:text-sm">Total Rombongan</p>
                        <p style="color: {{ $statValueColor }}; font-size: {{ $statValueSize }}px; font-family: {{ $statValueFont }};" class="font-bold mt-0 sm:mt-1">{{ number_format($totalRombongan) }}</p>
                    </div>
                </div>
            </div>

            <div class="glass-card p-3 sm:p-4">
                <div class="flex items-center gap-3 sm:gap-4">
                    <div class="stat-icon bg-purple-500/20 text-purple-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 sm:h-6 sm:w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    <div>
                        <p style="color: {{ $statLabelColor }}; font-size: {{ $statLabelSize }}px; font-family: {{ $statLabelFont }};" class="font-medium text-xs sm:text-sm">Anggota Rombongan</p>
                        <p style="color: {{ $statValueColor }}; font-size: {{ $statValueSize }}px; font-family: {{ $statValueFont }};" class="font-bold mt-0 sm:mt-1">{{ number_format($totalAnggotaRombongan) }}</p>
                    </div>
                </div>
            </div>

            <div class="glass-card p-3 sm:p-4">
                <div class="flex items-center gap-3 sm:gap-4">
                    <div class="stat-icon bg-blue-500/20 text-blue-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 sm:h-6 sm:w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <div>
                        <p style="color: {{ $statLabelColor }}; font-size: {{ $statLabelSize }}px; font-family: {{ $statLabelFont }};" class="font-medium text-xs sm:text-sm">Tamu Individu</p>
                        <p style="color: {{ $statValueColor }}; font-size: {{ $statValueSize }}px; font-family: {{ $statValueFont }};" class="font-bold mt-0 sm:mt-1">{{ number_format($totalTamu) }}</p>
                    </div>
                </div>
            </div>

            <div class="glass-card p-3 sm:p-4">
                <div class="flex items-center gap-2 sm:gap-3 mb-2 sm:mb-3">
                    <div class="glow-line !w-8 sm:!w-[60px]"></div>
                    <h2 style="color: {{ $sectionTitleColor }}; font-size: {{ $sectionTitleSize }}px;" class="font-semibold text-sm sm:text-base">Ringkasan Data</h2>
                </div>
                <div class="space-y-2">
                    <div class="flex items-center justify-between p-2 sm:p-3 bg-white/5 rounded-xl">
                        <div class="flex items-center gap-2 sm:gap-3">
                            <div class="w-2 h-2 sm:w-3 sm:h-3 rounded-full bg-blue-400"></div>
                            <span class="text-xs sm:text-sm" style="color: {{ $statLabelColor }};">Tamu Individu</span>
                        </div>
                        <span style="color: {{ $statValueColor }};" class="text-base sm:text-lg font-bold">{{ number_format($totalTamu) }}</span>
                    </div>
                    <div class="flex items-center justify-between p-2 sm:p-3 bg-white/5 rounded-xl">
                        <div class="flex items-center gap-2 sm:gap-3">
                            <div class="w-2 h-2 sm:w-3 sm:h-3 rounded-full bg-emerald-400"></div>
                            <span class="text-xs sm:text-sm" style="color: {{ $statLabelColor }};">Jumlah Rombongan</span>
                        </div>
                        <span style="color: {{ $statValueColor }};" class="text-base sm:text-lg font-bold">{{ number_format($totalRombongan) }}</span>
                    </div>
                    <div class="flex items-center justify-between p-2 sm:p-3 bg-white/5 rounded-xl">
                        <div class="flex items-center gap-2 sm:gap-3">
                            <div class="w-2 h-2 sm:w-3 sm:h-3 rounded-full bg-purple-400"></div>
                            <span class="text-xs sm:text-sm" style="color: {{ $statLabelColor }};">Anggota Rombongan</span>
                        </div>
                        <span style="color: {{ $statValueColor }};" class="text-base sm:text-lg font-bold">{{ number_format($totalAnggotaRombongan) }}</span>
                    </div>
                    <div class="flex items-center justify-between p-2 sm:p-3 bg-gradient-to-r from-blue-500/10 to-purple-500/10 rounded-xl border border-blue-500/20">
                        <div class="flex items-center gap-2 sm:gap-3">
                            <div class="w-2 h-2 sm:w-3 sm:h-3 rounded-full bg-amber-400"></div>
                            <span class="text-xs sm:text-sm font-medium" style="color: {{ $statLabelColor }};">Total Keseluruhan</span>
                        </div>
                        <span class="text-base sm:text-lg font-bold" style="color: {{ $statValueColor }};">{{ number_format($totalTamu + $totalAnggotaRombongan) }}</span>
                    </div>
                </div>
            </div>

            <div class="glass-card p-3 sm:p-4">
                <div class="flex items-center gap-2 sm:gap-3 mb-2 sm:mb-3">
                    <div class="glow-line !w-8 sm:!w-[60px]"></div>
                    <h2 style="color: {{ $sectionTitleColor }}; font-size: {{ $sectionTitleSize }}px;" class="font-semibold text-sm sm:text-base">Grafik Distribusi Tamu</h2>
                </div>
                <div class="chart-container" style="height: 200px;">
                    <canvas id="pieChart"></canvas>
                </div>
            </div>

            <div class="glass-card p-3 sm:p-4">
                <div class="flex items-center gap-2 sm:gap-3 mb-2 sm:mb-3">
                    <div class="glow-line !w-8 sm:!w-[60px]"></div>
                    <h2 style="color: {{ $sectionTitleColor }}; font-size: {{ $sectionTitleSize }}px;" class="font-semibold text-sm sm:text-base">Grafik Perbandingan Tamu</h2>
                </div>
                <div class="chart-container">
                    <canvas id="guestChart"></canvas>
                </div>
            </div>

        </div>

        @if (!empty($newsTitles))
        <div class="glass-card p-3 sm:p-4 mt-3 sm:mt-6 overflow-hidden">
            <div class="flex items-center gap-2 sm:gap-3 mb-2">
                <div class="glow-line !w-8 sm:!w-[60px]"></div>
                <h2 style="color: {{ $sectionTitleColor }}; font-size: {{ $sectionTitleSize }}px;" class="font-semibold text-sm sm:text-base">Berita Terkini</h2>
            </div>
            <div class="relative overflow-hidden" style="height: 40px;">
                <div class="absolute whitespace-nowrap flex items-center h-full" id="newsTicker">
                    <span class="inline-block" style="animation: ticker {{ $newsSpeed }}s linear infinite; font-family: {{ $newsFont }};">
                        @foreach ($newsTitles as $title)
                        <span class="mx-4 sm:mx-8" style="color: {{ $newsColor }}; font-size: {{ $newsSize }}px; font-family: {{ $newsFont }};">★ {{ $title }}</span>
                        @endforeach
                        @foreach ($newsTitles as $title)
                        <span class="mx-4 sm:mx-8" style="color: {{ $newsColor }}; font-size: {{ $newsSize }}px; font-family: {{ $newsFont }};">★ {{ $title }}</span>
                        @endforeach
                    </span>
                </div>
            </div>
        </div>
        @endif

        <footer class="mt-3 sm:mt-6 text-center text-gray-600 text-xs">
            &copy; {{ date('Y') }} {{ $siteTitle }}. All rights reserved.
        </footer>
    </div>

    <script>
        const tamuIndividu = {{ $totalTamu }};
        const rombongan = {{ $totalRombongan }};
        const anggotaRombongan = {{ $totalAnggotaRombongan }};
        const c1 = '{{ $chartColor1 }}';
        const c2 = '{{ $chartColor2 }}';
        const c3 = '{{ $chartColor3 }}';
        const p1 = '{{ $chartPieColor1 }}';
        const p2 = '{{ $chartPieColor2 }}';

        function hexToRgba(hex, alpha) {
            const r = parseInt(hex.slice(1,3), 16);
            const g = parseInt(hex.slice(3,5), 16);
            const b = parseInt(hex.slice(5,7), 16);
            return `rgba(${r},${g},${b},${alpha})`;
        }

        const barCtx = document.getElementById('guestChart').getContext('2d');
        new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: ['Tamu Individu', 'Rombongan', 'Anggota Rombongan'],
                datasets: [{
                    label: 'Jumlah',
                    data: [tamuIndividu, rombongan, anggotaRombongan],
                    backgroundColor: [
                        hexToRgba(c1, 0.7),
                        hexToRgba(c2, 0.7),
                        hexToRgba(c3, 0.7),
                    ],
                    borderColor: [
                        hexToRgba(c1, 1),
                        hexToRgba(c2, 1),
                        hexToRgba(c3, 1),
                    ],
                    borderWidth: 2,
                    borderRadius: 8,
                    barPercentage: 0.6,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: '{{ $chartLabelColor }}',
                            font: { size: {{ $chartLabelSize }} },
                            stepSize: 1,
                        },
                        grid: {
                            color: 'rgba(255,255,255,0.05)',
                        },
                    },
                    x: {
                        ticks: {
                            color: '{{ $chartLegendColor }}',
                            font: { size: {{ $chartLabelSize }} },
                        },
                        grid: {
                            display: false,
                        },
                    },
                },
            },
        });

        const pieCtx = document.getElementById('pieChart').getContext('2d');
        new Chart(pieCtx, {
            type: 'doughnut',
            data: {
                labels: ['Tamu Individu', 'Anggota Rombongan'],
                datasets: [{
                    data: [tamuIndividu, anggotaRombongan],
                    backgroundColor: [
                        hexToRgba(p1, 0.8),
                        hexToRgba(p2, 0.8),
                    ],
                    borderColor: [
                        hexToRgba(p1, 1),
                        hexToRgba(p2, 1),
                    ],
                    borderWidth: 2,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: '{{ $chartLegendColor }}',
                            padding: 16,
                            font: { size: {{ $chartLegendSize }} },
                        },
                    },
                },
                cutout: '65%',
            },
        });

        let currentSlide = 0;
        const slides = document.querySelectorAll('.gallery-slide');
        const dots = document.querySelectorAll('.gallery-dot');
        const totalSlides = slides.length;

        function showSlide(idx) {
            if (totalSlides === 0) return;
            currentSlide = ((idx % totalSlides) + totalSlides) % totalSlides;
            slides.forEach((s, i) => s.classList.toggle('opacity-100', i === currentSlide));
            dots.forEach((d, i) => d.classList.toggle('bg-white', i === currentSlide));
        }

        function nextSlide() { showSlide(currentSlide + 1); }
        function prevSlide() { showSlide(currentSlide - 1); }

        dots.forEach(d => d.addEventListener('click', () => showSlide(parseInt(d.dataset.index))));

        if (totalSlides > 1) setInterval(() => showSlide(currentSlide + 1), 4000);

        const cards = document.querySelectorAll('.glass-card');
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        cards.forEach(card => {
            card.addEventListener('mousemove', (e) => {
                if (reduceMotion) return;
                const rect = card.getBoundingClientRect();
                const px = (e.clientX - rect.left) / rect.width;
                const py = (e.clientY - rect.top) / rect.height;
                card.style.setProperty('--rx', `${((py - 0.5) * -8).toFixed(2)}deg`);
                card.style.setProperty('--ry', `${((px - 0.5) * 10).toFixed(2)}deg`);
                card.style.setProperty('--mx', `${(px * 100).toFixed(1)}%`);
                card.style.setProperty('--my', `${(py * 100).toFixed(1)}%`);
            });
            card.addEventListener('mouseleave', () => {
                card.style.setProperty('--rx', '0deg');
                card.style.setProperty('--ry', '0deg');
                card.style.setProperty('--mx', '50%');
                card.style.setProperty('--my', '50%');
            });
        });
    </script>
</body>
</html>