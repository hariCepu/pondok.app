@php
    $santri = $data['santri'];
    $presensi = $data['presensi'];
    $pelanggaran = $data['pelanggaran'];
    $pembinaan = $data['pembinaan'];
    $ringkasan = $data['ringkasan'];
    $timeline = $data['timeline'];
    $tanggal = $data['tanggal'];
@endphp

@if (!$santri)
    <div class="p-6 text-sm" style="color:#6b7280">
        Silakan pilih santri untuk melihat monitoring kegiatan harian.
    </div>
@else
    <x-filament::section>
        <x-slot name="heading">
            <div class="flex items-center gap-3">
                <div class="text-lg font-bold">{{ $santri->nama }}</div>
                <x-filament::badge color="gray">NIS: {{ $santri->nis }}</x-filament::badge>
            </div>
        </x-slot>
        <x-slot name="description">
            {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('l, d F Y') }}
            @if ($santri->kamarSantri)
                • Kamar: {{ $santri->kamarSantri->nama_kamar }}
            @endif
        </x-slot>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mt-2">
            <x-filament::section class="p-4" style="border-left:4px solid #10b981">
                <div class="text-xs" style="color:#6b7280">HADIR</div>
                <div class="text-2xl font-bold" style="color:#059669">{{ $ringkasan['hadir'] }}</div>
            </x-filament::section>
            <x-filament::section class="p-4" style="border-left:4px solid #f59e0b">
                <div class="text-xs" style="color:#6b7280">TERLAMBAT</div>
                <div class="text-2xl font-bold" style="color:#d97706">{{ $ringkasan['terlambat'] }}</div>
            </x-filament::section>
            <x-filament::section class="p-4" style="border-left:4px solid #0ea5e9">
                <div class="text-xs" style="color:#6b7280">IZIN</div>
                <div class="text-2xl font-bold" style="color:#0284c7">{{ $ringkasan['izin'] }}</div>
            </x-filament::section>
            <x-filament::section class="p-4" style="border-left:4px solid #f43f5e">
                <div class="text-xs" style="color:#6b7280">SAKIT</div>
                <div class="text-2xl font-bold" style="color:#e11d48">{{ $ringkasan['sakit'] }}</div>
            </x-filament::section>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mt-3">
            <x-filament::section class="p-4" style="border-left:4px solid #6b7280">
                <div class="text-xs" style="color:#6b7280">TIDAK HADIR</div>
                <div class="text-2xl font-bold" style="color:#4b5563">{{ $ringkasan['tidak_hadir'] }}</div>
            </x-filament::section>
            <x-filament::section class="p-4" style="border-left:4px solid #ef4444">
                <div class="text-xs" style="color:#6b7280">PELANGGARAN</div>
                <div class="text-2xl font-bold" style="color:#dc2626">{{ $ringkasan['pelanggaran'] }}</div>
            </x-filament::section>
            <x-filament::section class="p-4" style="border-left:4px solid #8b5cf6">
                <div class="text-xs" style="color:#6b7280">PEMBINAAN BELUM</div>
                <div class="text-2xl font-bold" style="color:#7c3aed">{{ $ringkasan['pembinaan_belum'] }}</div>
            </x-filament::section>
            <x-filament::section class="p-4" style="border-left:4px solid #f59e0b">
                <div class="text-xs" style="color:#6b7280">TOTAL POIN</div>
                <div class="text-2xl font-bold" style="color:#d97706">{{ $ringkasan['total_poin'] }}</div>
            </x-filament::section>
        </div>

        <div class="mt-6">
            <h3 class="text-base font-semibold mb-4">TIMELINE AKTIVITAS HARIAN (PAGI — MALAM)</h3>

            @if ($timeline->isEmpty())
                <p class="text-sm" style="color:#6b7280">Belum ada aktivitas tercatat pada tanggal ini.</p>
            @else
                <ol class="relative border-s border-gray-200 dark:border-gray-700 ms-3 space-y-6">
                    @foreach ($timeline as $item)
                        <li class="ms-6">
                            <span class="absolute flex items-center justify-center w-8 h-8 -start-4 rounded-full ring-4 ring-white dark:ring-gray-900"
                                  style="background:{{ match($item['warna']) { 'emerald'=>'#10b981', 'amber'=>'#f59e0b', 'sky'=>'#0ea5e9', 'rose'=>'#f43f5e', 'danger'=>'#ef4444', default=>'#6b7280' } }}">
                                @if ($item['tipe'] === 'presensi')
                                    <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                @elseif ($item['tipe'] === 'pelanggaran')
                                    <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" /></svg>
                                @else
                                    <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" /></svg>
                                @endif
                            </span>
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="text-sm font-semibold">{{ $item['judul'] }}</span>
                                        <x-filament::badge color="{{ $item['warna'] }}">{{ $item['label'] }}</x-filament::badge>
                                    </div>
                                    @if ($item['detail'])
                                        <p class="text-sm mt-1" style="color:#6b7280">{{ $item['detail'] }}</p>
                                    @endif
                                </div>
                                @if ($item['jam'])
                                    <span class="text-sm font-mono font-semibold whitespace-nowrap" style="color:#6b7280">{{ $item['jam'] }}</span>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ol>
            @endif
        </div>
    </x-filament::section>
@endif
