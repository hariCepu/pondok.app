<div class="grid gap-6">
    <x-filament::section>
        <x-slot name="heading">Aturan Status Perkembangan Wali</x-slot>
        <x-slot name="description">
            Konfigurasi ini dipakai Portal Wali untuk menentukan status perkembangan santri
            (Baik / Perlu Perhatian / Perlu Pembinaan) dan perilaku tampilan pelanggaran.
        </x-slot>

        <div class="mt-4 max-w-2xl">
            {{ $this->form }}
        </div>
    </x-filament::section>
</div>
