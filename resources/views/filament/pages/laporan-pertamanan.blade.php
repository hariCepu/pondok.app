<div class="grid gap-6">

    @php
        $data = $this->getData(request());
        $rupiah = fn ($v) => 'Rp ' . number_format((float) $v, 0, ',', '.');
        $fotoUrl = fn ($path) => $path ? \Illuminate\Support\Facades\Storage::disk('public')->url($path) : null;
    @endphp

    <x-filament::section>
        <x-slot name="heading">Laporan Bulanan Pertamanan &amp; Green House</x-slot>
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
                <a href="{{ route('pertamanan-laporan', ['bulan' => $data['bulan'] ?? $data['dari']->format('Y-m')]) }}"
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
            <x-slot name="heading">Kegiatan Pertamanan</x-slot>
            <x-slot name="description">{{ $data['kegiatan']->count() }} kegiatan pada periode ini.</x-slot>

            <div class="mt-4 overflow-x-auto">
                @if ($data['kegiatan']->isEmpty())
                    <p class="text-sm text-gray-500 dark:text-gray-400">Tidak ada kegiatan.</p>
                @else
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b text-left text-gray-500 dark:text-gray-400">
                                <th class="py-2 pr-2">Tanggal</th>
                                <th class="py-2 pr-2">Lokasi</th>
                                <th class="py-2 pr-2">Jenis</th>
                                <th class="py-2 text-right">Petugas</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data['kegiatan'] as $k)
                                <tr class="border-b">
                                    <td class="py-2 pr-2">{{ $k->tanggal->format('d M Y') }}</td>
                                    <td class="py-2 pr-2 font-medium">{{ $k->lokasi?->nama }}</td>
                                    <td class="py-2 pr-2">{{ \App\Models\PertamananKegiatan::jenisKegiatanLabels()[$k->jenis_kegiatan] ?? $k->jenis_kegiatan }}</td>
                                    <td class="py-2 text-right">{{ $k->petugas }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>

            @php $fotos = $data['kegiatan']->filter(fn ($k) => $k->dokumentasi); @endphp
            @if ($fotos->isNotEmpty())
                <div class="mt-4 grid grid-cols-3 gap-3">
                    @foreach ($fotos as $k)
                        <div class="overflow-hidden rounded-lg border">
                            <img src="{{ $fotoUrl($k->dokumentasi) }}" class="h-24 w-full object-cover" alt="Foto Kegiatan" />
                            <div class="px-2 py-1 text-xs text-gray-500">
                                {{ $k->tanggal->format('d M') }} • {{ $k->lokasi?->nama }}
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </x-filament::section>

        <x-filament::section>
            <x-slot name="heading">Hasil Green House</x-slot>
            <x-slot name="description">{{ $data['hasil']->count() }} hasil • Total {{ $rupiah($data['hasil']->sum('total')) }}.</x-slot>

            <div class="mt-4 overflow-x-auto">
                @if ($data['hasil']->isEmpty())
                    <p class="text-sm text-gray-500 dark:text-gray-400">Tidak ada hasil.</p>
                @else
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b text-left text-gray-500 dark:text-gray-400">
                                <th class="py-2 pr-2">Tanggal</th>
                                <th class="py-2 pr-2">Kategori</th>
                                <th class="py-2 pr-2">Nama</th>
                                <th class="py-2 text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data['hasil'] as $h)
                                <tr class="border-b">
                                    <td class="py-2 pr-2">{{ $h->tanggal->format('d M Y') }}</td>
                                    <td class="py-2 pr-2">{{ \App\Models\PertamananHasil::kategoriLabels()[$h->kategori] ?? $h->kategori }}</td>
                                    <td class="py-2 pr-2 font-medium">{{ $h->nama_hasil }}</td>
                                    <td class="py-2 text-right">{{ $rupiah($h->total) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>

            @php $fotos = $data['hasil']->filter(fn ($h) => $h->dokumentasi); @endphp
            @if ($fotos->isNotEmpty())
                <div class="mt-4 grid grid-cols-3 gap-3">
                    @foreach ($fotos as $h)
                        <div class="overflow-hidden rounded-lg border">
                            <img src="{{ $fotoUrl($h->dokumentasi) }}" class="h-24 w-full object-cover" alt="Foto Hasil" />
                            <div class="px-2 py-1 text-xs text-gray-500">
                                {{ $h->tanggal->format('d M') }} • {{ $h->nama_hasil }}
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </x-filament::section>

    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <x-filament::section>
            <x-slot name="heading">Rekapitulasi Kas Kecil</x-slot>
            <x-slot name="description">Rekap kas kecil pada periode ini.</x-slot>

            <div class="mt-4 space-y-3 text-sm">
                <div class="flex items-center justify-between border-b pb-2">
                    <span class="text-gray-600 dark:text-gray-400">Saldo Awal</span>
                    <span class="font-semibold">{{ $rupiah($data['saldoAwal']) }}</span>
                </div>
                <div class="flex items-center justify-between border-b pb-2">
                    <span class="text-gray-600 dark:text-gray-400">Total Pemasukan</span>
                    <span class="font-semibold text-green-600">{{ $rupiah($data['totalPemasukan']) }}</span>
                </div>
                <div class="flex items-center justify-between border-b pb-2">
                    <span class="text-gray-600 dark:text-gray-400">Total Pengeluaran</span>
                    <span class="font-semibold text-red-600">{{ $rupiah($data['totalPengeluaran']) }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="font-semibold text-gray-800 dark:text-gray-200">Saldo Akhir</span>
                    <span class="text-base font-bold text-orange-600">{{ $rupiah($data['saldoAkhir']) }}</span>
                </div>
            </div>

            <div class="mt-4 border-t pt-4 text-sm">
                <div class="mb-2 font-semibold">Rincian Hasil per Kategori</div>
                @forelse ($data['perKategori'] as $kategori => $total)
                    <div class="flex items-center justify-between border-b py-1">
                        <span>{{ \App\Models\PertamananHasil::kategoriLabels()[$kategori] ?? $kategori }}</span>
                        <span class="font-semibold">{{ $rupiah($total) }}</span>
                    </div>
                @empty
                    <p class="text-sm text-gray-500 dark:text-gray-400">Tidak ada hasil.</p>
                @endforelse
            </div>
        </x-filament::section>

        <x-filament::section>
            <x-slot name="heading">Transaksi Kas Kecil</x-slot>
            <x-slot name="description">{{ $data['pemasukan']->count() }} masuk / {{ $data['pengeluaran']->count() }} keluar.</x-slot>

            <div class="mt-4 overflow-x-auto">
                @if ($data['pemasukan']->isEmpty() && $data['pengeluaran']->isEmpty())
                    <p class="text-sm text-gray-500 dark:text-gray-400">Tidak ada transaksi kas kecil.</p>
                @else
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b text-left text-gray-500 dark:text-gray-400">
                                <th class="py-2 pr-2">Tanggal</th>
                                <th class="py-2 pr-2">Uraian</th>
                                <th class="py-2 pr-2">Jenis</th>
                                <th class="py-2 text-right">Nominal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data['pemasukan']->merge($data['pengeluaran'])->sortBy('tanggal') as $r)
                                <tr class="border-b">
                                    <td class="py-2 pr-2">{{ $r->tanggal->format('d M Y') }}</td>
                                    <td class="py-2 pr-2">{{ $r->keterangan }}</td>
                                    <td class="py-2 pr-2">{{ \App\Models\PertamananKasKecil::jenisLabels()[$r->jenis] ?? $r->jenis }}</td>
                                    <td class="py-2 text-right">{{ $rupiah($r->nominal) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </x-filament::section>

    </div>

</div>
