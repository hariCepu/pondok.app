@php
    $riwayat = $riwayat ?? [];
@endphp

<div>
    @if (empty($riwayat))
        <p class="text-sm" style="color:#6b7280">Belum ada presensi kegiatan tercatat.</p>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b" style="color:#6b7280">
                        <th class="text-left py-2 pr-3">Santri</th>
                        <th class="text-left py-2 pr-3">Kegiatan</th>
                        <th class="text-left py-2 pr-3">Tanggal</th>
                        <th class="text-left py-2 pr-3">Jam</th>
                        <th class="text-left py-2 pr-3">Status</th>
                        <th class="text-left py-2">Metode</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($riwayat as $row)
                        <tr class="border-b">
                            <td class="py-2 pr-3">
                                <span class="font-semibold">{{ $row['nama'] }}</span>
                                <span class="text-xs" style="color:#6b7280">({{ $row['nis'] }})</span>
                            </td>
                            <td class="py-2 pr-3">{{ $row['kegiatan'] }}</td>
                            <td class="py-2 pr-3 whitespace-nowrap">{{ $row['tanggal'] }}</td>
                            <td class="py-2 pr-3 whitespace-nowrap font-mono">{{ $row['jam'] }}</td>
                            <td class="py-2 pr-3">
                                <x-filament::badge
                                    color="{{ match($row['status']) { 'hadir'=>'emerald', 'terlambat'=>'amber', 'izin'=>'sky', 'sakit'=>'rose', default=>'gray' } }}">
                                    {{ $row['status_label'] }}
                                </x-filament::badge>
                            </td>
                            <td class="py-2">
                                <x-filament::badge color="gray">{{ $row['metode'] }}</x-filament::badge>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
