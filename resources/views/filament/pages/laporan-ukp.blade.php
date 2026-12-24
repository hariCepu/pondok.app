<div class="grid gap-6">

    @php
        $data = $this->getData();
    @endphp

    <x-filament::section>
        <x-slot name="heading">Pemeriksaan Hari Ini</x-slot>
        <x-slot name="description">Pasien yang diperiksa pada hari ini ({{ $data['pemeriksaan_hari_ini']->count() }} pemeriksaan).</x-slot>

        <div class="mt-4 overflow-x-auto">
            @if ($data['pemeriksaan_hari_ini']->isEmpty())
                <p class="text-sm text-gray-500 dark:text-gray-400">Tidak ada pemeriksaan hari ini.</p>
            @else
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b text-left text-gray-500 dark:text-gray-400">
                            <th class="py-2 pr-2">Pasien</th>
                            <th class="py-2 pr-2">Unit</th>
                            <th class="py-2 pr-2">Keluhan</th>
                            <th class="py-2 text-right">Keputusan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data['pemeriksaan_hari_ini'] as $p)
                            <tr class="border-b">
                                <td class="py-2 pr-2 font-medium">{{ $p->pasienKesehatan?->nama_lengkap }}</td>
                                <td class="py-2 pr-2">{{ $p->unit?->nama }}</td>
                                <td class="py-2 pr-2">{{ \Illuminate\Support\Str::limit($p->keluhan, 40) }}</td>
                                <td class="py-2 text-right">{{ \App\Models\UkpPemeriksaan::keputusanLabels()[$p->keputusan] ?? $p->keputusan }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </x-filament::section>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <x-filament::section>
            <x-slot name="heading">Rawat Inap Aktif</x-slot>
            <x-slot name="description">Pasien yang sedang dirawat ({{ $data['rawat_inap_aktif']->count() }} pasien).</x-slot>

            <div class="mt-4 overflow-x-auto">
                @if ($data['rawat_inap_aktif']->isEmpty())
                    <p class="text-sm text-gray-500 dark:text-gray-400">Tidak ada pasien rawat inap aktif.</p>
                @else
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b text-left text-gray-500 dark:text-gray-400">
                                <th class="py-2 pr-2">Pasien</th>
                                <th class="py-2 pr-2">Bed</th>
                                <th class="py-2 pr-2">Masuk</th>
                                <th class="py-2 text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data['rawat_inap_aktif'] as $ri)
                                <tr class="border-b">
                                    <td class="py-2 pr-2 font-medium">{{ $ri->pasienKesehatan?->nama_lengkap }}</td>
                                    <td class="py-2 pr-2">{{ $ri->bed?->nama_bed }}</td>
                                    <td class="py-2 pr-2">{{ optional($ri->tanggal_masuk)->format('d M Y') }}</td>
                                    <td class="py-2 text-right">{{ \App\Models\UkpRawatInap::statusLabels()[$ri->status] ?? $ri->status }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </x-filament::section>

        <x-filament::section>
            <x-slot name="heading">Rujukan Terbaru</x-slot>
            <x-slot name="description">Riwayat rujukan rumah sakit terakhir ({{ $data['rujukan']->count() }} rujukan).</x-slot>

            <div class="mt-4 overflow-x-auto">
                @if ($data['rujukan']->isEmpty())
                    <p class="text-sm text-gray-500 dark:text-gray-400">Belum ada rujukan.</p>
                @else
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b text-left text-gray-500 dark:text-gray-400">
                                <th class="py-2 pr-2">Pasien</th>
                                <th class="py-2 pr-2">Rumah Sakit</th>
                                <th class="py-2 text-right">Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data['rujukan'] as $r)
                                <tr class="border-b">
                                    <td class="py-2 pr-2 font-medium">{{ $r->pasienKesehatan?->nama_lengkap }}</td>
                                    <td class="py-2 pr-2">{{ $r->nama_rumah_sakit }}</td>
                                    <td class="py-2 text-right">{{ optional($r->tanggal)->format('d M Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </x-filament::section>

    </div>

</div>
