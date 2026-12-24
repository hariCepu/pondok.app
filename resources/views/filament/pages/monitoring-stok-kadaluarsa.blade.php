<div class="grid gap-6">

    <x-filament::section>
        <x-slot name="heading">Penyaring Unit</x-slot>
        <x-slot name="description">Filter data stok dan kadaluarsa per unit UKP.</x-slot>

        <div class="mt-4 max-w-2xl">
            {{ $this->form }}
        </div>
    </x-filament::section>

    @php
        $data = $this->getData();
    @endphp

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <x-filament::section>
            <x-slot name="heading">Stok Menipis / Habis</x-slot>
            <x-slot name="description">Obat dengan stok <= stok minimum ({{ $data['stok_menipis']->count() }} item).</x-slot>

            <div class="mt-4 overflow-x-auto">
                @if ($data['stok_menipis']->isEmpty())
                    <p class="text-sm text-gray-500 dark:text-gray-400">Tidak ada obat dengan stok menipis.</p>
                @else
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b text-left text-gray-500 dark:text-gray-400">
                                <th class="py-2 pr-2">Nama</th>
                                <th class="py-2 pr-2">Unit</th>
                                <th class="py-2 pr-2 text-right">Stok</th>
                                <th class="py-2 text-right">Min.</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data['stok_menipis'] as $obat)
                                <tr class="border-b">
                                    <td class="py-2 pr-2 font-medium">{{ $obat->nama }}</td>
                                    <td class="py-2 pr-2">{{ $obat->unit?->nama }}</td>
                                    <td class="py-2 pr-2 text-right font-bold text-danger-600">{{ number_format($obat->stok, 0) }}</td>
                                    <td class="py-2 text-right">{{ number_format($obat->stok_minimum, 0) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </x-filament::section>

        <x-filament::section>
            <x-slot name="heading">Obat Mendekati Kadaluarsa</x-slot>
            <x-slot name="description">Obat kadaluarsa dalam 90 hari ke depan ({{ $data['kadaluarsa']->count() }} item).</x-slot>

            <div class="mt-4 overflow-x-auto">
                @if ($data['kadaluarsa']->isEmpty())
                    <p class="text-sm text-gray-500 dark:text-gray-400">Tidak ada obat yang akan kadaluarsa.</p>
                @else
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b text-left text-gray-500 dark:text-gray-400">
                                <th class="py-2 pr-2">Nama</th>
                                <th class="py-2 pr-2">Unit</th>
                                <th class="py-2 pr-2 text-right">Stok</th>
                                <th class="py-2 text-right">Kadaluarsa</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data['kadaluarsa'] as $obat)
                                <tr class="border-b">
                                    <td class="py-2 pr-2 font-medium">{{ $obat->nama }}</td>
                                    <td class="py-2 pr-2">{{ $obat->unit?->nama }}</td>
                                    <td class="py-2 pr-2 text-right">{{ number_format($obat->stok, 0) }}</td>
                                    <td class="py-2 text-right text-warning-600">
                                        {{ optional($obat->tanggal_kadaluarsa)->format('d M Y') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </x-filament::section>

    </div>

</div>
