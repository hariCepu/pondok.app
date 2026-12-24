<div class="grid gap-6">

    @php
        $data = $this->getData(request());
        $rupiah = fn ($v) => 'Rp ' . number_format((float) $v, 0, ',', '.');
        $fotoUrl = fn ($path) => $path ? \Illuminate\Support\Facades\Storage::disk('public')->url($path) : null;
    @endphp

    <x-filament::section>
        <x-slot name="heading">Laporan Bulanan Bengkel &amp; Sopir</x-slot>
        <x-slot name="description">Periode {{ $data['dari']->translatedFormat('d F Y') }} s.d. {{ $data['sampai']->translatedFormat('d F Y') }}.</x-slot>

        <div class="mt-4 flex flex-wrap items-end gap-3">
            <form method="get" action="{{ url()->current() }}" class="flex flex-wrap items-end gap-3">
                <div>
                    <label class="text-xs font-medium text-gray-500 dark:text-gray-400">Bulan</label>
                    <input
                        type="month"
                        name="bulan"
                        value="{{ $data['bulan'] ?? $data['dari']->format('Y-m') }}"
                        class="mt-1 rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-800"
                    >
                </div>
                <button type="submit"
                    class="inline-flex items-center gap-2 rounded-lg bg-gray-700 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-800">
                    Tampilkan
                </button>
            </form>
            <div>
                <a href="{{ route('bengkel-sopir-laporan', ['bulan' => $data['bulan'] ?? $data['dari']->format('Y-m')]) }}"
                   target="_blank"
                   class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                    <x-filament::icon icon="heroicon-o-printer" class="h-4 w-4" />
                    Cetak Laporan
                </a>
            </div>
        </div>
    </x-filament::section>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <x-filament::section>
            <x-slot name="heading">Perbengkelan</x-slot>
            <x-slot name="description">{{ $data['perbaikan']->count() }} perbaikan • Biaya {{ $rupiah($data['perbaikan']->sum('biaya')) }}.</x-slot>

            <div class="mt-4 overflow-x-auto">
                @if ($data['perbaikan']->isEmpty())
                    <p class="text-sm text-gray-500 dark:text-gray-400">Tidak ada data perbaikan.</p>
                @else
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b text-left text-gray-500 dark:text-gray-400">
                                <th class="py-2 pr-2">Tanggal</th>
                                <th class="py-2 pr-2">Kendaraan</th>
                                <th class="py-2 pr-2">Jenis</th>
                                <th class="py-2 text-right">Biaya</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data['perbaikan'] as $p)
                                <tr class="border-b">
                                    <td class="py-2 pr-2">{{ $p->tanggal->format('d M Y') }}</td>
                                    <td class="py-2 pr-2 font-medium">{{ $p->kendaraan?->no_plat }}</td>
                                    <td class="py-2 pr-2">{{ $p->jenisPerbaikan?->nama }}</td>
                                    <td class="py-2 text-right">{{ $rupiah($p->biaya) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>

            @php $fotos = $data['perbaikan']->filter(fn ($p) => $p->foto_kegiatan); @endphp
            @if ($fotos->isNotEmpty())
                <div class="mt-4 grid grid-cols-3 gap-3">
                    @foreach ($fotos as $p)
                        <div class="overflow-hidden rounded-lg border">
                            <img src="{{ $fotoUrl($p->foto_kegiatan) }}" class="h-24 w-full object-cover" alt="Foto Kegiatan" />
                            <div class="px-2 py-1 text-xs text-gray-500">
                                {{ $p->tanggal->format('d M') }} • {{ $p->kendaraan?->no_plat }}
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </x-filament::section>

        <x-filament::section>
            <x-slot name="heading">Kegiatan Sopir</x-slot>
            <x-slot name="description">{{ $data['kegiatan']->count() }} kegiatan pada periode ini.</x-slot>

            <div class="mt-4 overflow-x-auto">
                @if ($data['kegiatan']->isEmpty())
                    <p class="text-sm text-gray-500 dark:text-gray-400">Tidak ada kegiatan sopir.</p>
                @else
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b text-left text-gray-500 dark:text-gray-400">
                                <th class="py-2 pr-2">Tanggal</th>
                                <th class="py-2 pr-2">Kendaraan</th>
                                <th class="py-2 pr-2">Tujuan</th>
                                <th class="py-2 text-right">Sopir</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data['kegiatan'] as $k)
                                <tr class="border-b">
                                    <td class="py-2 pr-2">{{ $k->tanggal->format('d M Y') }}</td>
                                    <td class="py-2 pr-2 font-medium">{{ $k->kendaraan?->no_plat }}</td>
                                    <td class="py-2 pr-2">{{ \Illuminate\Support\Str::limit($k->tujuan, 32) }}</td>
                                    <td class="py-2 text-right">{{ $k->sopir?->nama }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>

            @php $fotos = $data['kegiatan']->filter(fn ($k) => $k->foto_kegiatan); @endphp
            @if ($fotos->isNotEmpty())
                <div class="mt-4 grid grid-cols-3 gap-3">
                    @foreach ($fotos as $k)
                        <div class="overflow-hidden rounded-lg border">
                            <img src="{{ $fotoUrl($k->foto_kegiatan) }}" class="h-24 w-full object-cover" alt="Foto Kegiatan" />
                            <div class="px-2 py-1 text-xs text-gray-500">
                                {{ $k->tanggal->format('d M') }} • {{ $k->kendaraan?->no_plat }}
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </x-filament::section>

    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <x-filament::section>
            <x-slot name="heading">Pemakaian Kendaraan</x-slot>
            <x-slot name="description">{{ $data['pemakaian']->count() }} pemakaian pada periode ini.</x-slot>

            <div class="mt-4 overflow-x-auto">
                @if ($data['pemakaian']->isEmpty())
                    <p class="text-sm text-gray-500 dark:text-gray-400">Tidak ada pemakaian kendaraan.</p>
                @else
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b text-left text-gray-500 dark:text-gray-400">
                                <th class="py-2 pr-2">Tanggal</th>
                                <th class="py-2 pr-2">Kendaraan</th>
                                <th class="py-2 pr-2">Keperluan</th>
                                <th class="py-2 text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data['pemakaian'] as $pk)
                                <tr class="border-b">
                                    <td class="py-2 pr-2">{{ $pk->tanggal->format('d M Y') }}</td>
                                    <td class="py-2 pr-2 font-medium">{{ $pk->kendaraan?->no_plat }}</td>
                                    <td class="py-2 pr-2">{{ \Illuminate\Support\Str::limit($pk->keperluan, 32) }}</td>
                                    <td class="py-2 text-right">{{ \App\Models\PemakaianKendaraan::statusLabels()[$pk->status] ?? $pk->status }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </x-filament::section>

        <x-filament::section>
            <x-slot name="heading">Pencucian Kendaraan</x-slot>
            <x-slot name="description">{{ $data['pencucian']->count() }} pencucian • Biaya {{ $rupiah($data['pencucian']->sum('biaya')) }}.</x-slot>

            <div class="mt-4 overflow-x-auto">
                @if ($data['pencucian']->isEmpty())
                    <p class="text-sm text-gray-500 dark:text-gray-400">Tidak ada pencucian kendaraan.</p>
                @else
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b text-left text-gray-500 dark:text-gray-400">
                                <th class="py-2 pr-2">Tanggal</th>
                                <th class="py-2 pr-2">Kendaraan</th>
                                <th class="py-2 pr-2">Jenis Cuci</th>
                                <th class="py-2 text-right">Biaya</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data['pencucian'] as $c)
                                <tr class="border-b">
                                    <td class="py-2 pr-2">{{ $c->tanggal->format('d M Y') }}</td>
                                    <td class="py-2 pr-2 font-medium">{{ $c->kendaraan?->no_plat }}</td>
                                    <td class="py-2 pr-2">{{ \App\Models\PencucianKendaraan::jenisCuciLabels()[$c->jenis_cuci] ?? $c->jenis_cuci }}</td>
                                    <td class="py-2 text-right">{{ $rupiah($c->biaya) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>

            @php $fotos = $data['pencucian']->filter(fn ($c) => $c->foto_kegiatan); @endphp
            @if ($fotos->isNotEmpty())
                <div class="mt-4 grid grid-cols-3 gap-3">
                    @foreach ($fotos as $c)
                        <div class="overflow-hidden rounded-lg border">
                            <img src="{{ $fotoUrl($c->foto_kegiatan) }}" class="h-24 w-full object-cover" alt="Foto Kegiatan" />
                            <div class="px-2 py-1 text-xs text-gray-500">
                                {{ $c->tanggal->format('d M') }} • {{ $c->kendaraan?->no_plat }}
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </x-filament::section>

    </div>

</div>