<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan - {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background: #0f172a; min-height: 100vh; }
    </style>
</head>
<body class="text-white">
    <div class="max-w-3xl mx-auto px-6 py-12">
        <a href="{{ url('/') }}" class="text-blue-400 hover:text-blue-300 text-sm mb-6 inline-block">&larr; Kembali ke Dashboard</a>
        <h1 class="text-2xl font-bold mb-2">Pengaturan Tampilan</h1>
        <p class="text-gray-400 text-sm mb-8">Atur tampilan halaman utama sesuai keinginan.</p>

        @if (session('success'))
            <div class="bg-emerald-500/20 border border-emerald-500/40 rounded-xl p-4 mb-6 text-emerald-300 text-sm">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('pengaturan') }}" class="space-y-6" enctype="multipart/form-data">
            @csrf

            <div class="glass-card p-6" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.08); border-radius: 20px;">
                <label class="block text-sm font-medium text-gray-300 mb-2">Judul Website</label>
                <input type="text" name="site_title" value="{{ old('site_title', $siteTitle) }}"
                    placeholder="PONDPES MINHAAJURROSYIDIIN"
                    class="w-full px-4 py-3 rounded-xl bg-white/10 border border-white/10 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                @error('site_title') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                <p class="text-gray-500 text-xs mt-2">Teks judul utama yang tampil di halaman depan.</p>
            </div>

            <div class="glass-card p-6" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.08); border-radius: 20px;">
                <label class="block text-sm font-medium text-gray-300 mb-2">Subjudul (Nama Aplikasi)</label>
                <input type="text" name="subtitle_text" value="{{ old('subtitle_text', $subtitleText) }}"
                    placeholder="NAMA : APLIKASI MANAGEMEN PONDOK"
                    class="w-full px-4 py-3 rounded-xl bg-white/10 border border-white/10 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                @error('subtitle_text') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mt-4 pt-4 border-t border-white/10">
                    <div>
                        <label class="block text-xs text-gray-400 mb-1">Warna Subjudul</label>
                        <div class="flex items-center gap-2">
                            <input type="color" name="subtitle_color" value="{{ old('subtitle_color', $subtitleColor) }}"
                                class="w-10 h-10 rounded-lg bg-white/10 border border-white/10 cursor-pointer">
                            <input type="text" name="subtitle_color_text" value="{{ old('subtitle_color', $subtitleColor) }}"
                                class="flex-1 px-3 py-2 rounded-lg bg-white/10 border border-white/10 text-white text-xs focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-400 mb-1">Ukuran Subjudul (px)</label>
                        <input type="number" name="subtitle_size" value="{{ old('subtitle_size', $subtitleSize) }}"
                            min="10" max="40"
                            class="w-full px-3 py-2 rounded-lg bg-white/10 border border-white/10 text-white text-xs focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-400 mb-1">Font Subjudul</label>
                        <select name="subtitle_font"
                            class="w-full px-3 py-2 rounded-lg bg-white/10 border border-white/10 text-white text-xs focus:outline-none focus:ring-2 focus:ring-blue-500">
                            @php $fonts = [
                                'Inter, system-ui, sans-serif' => 'Inter (Default)',
                                'Poppins, sans-serif' => 'Poppins',
                                'Roboto, sans-serif' => 'Roboto',
                                '"Open Sans", sans-serif' => 'Open Sans',
                                'Montserrat, sans-serif' => 'Montserrat',
                                'Lato, sans-serif' => 'Lato',
                                'Nunito, sans-serif' => 'Nunito',
                                'Raleway, sans-serif' => 'Raleway',
                                'Merriweather, serif' => 'Merriweather',
                                '"Times New Roman", serif' => 'Times New Roman',
                            ]; @endphp
                            @foreach ($fonts as $val => $label)
                                <option value="{{ $val }}" {{ old('subtitle_font', $subtitleFont) == $val ? 'selected' : '' }}
                                    class="bg-gray-800">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <p class="text-gray-500 text-xs mt-2">Teks subjudul yang tampil di bawah judul.</p>
            </div>

            <div class="glass-card p-6" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.08); border-radius: 20px;">
                <label class="block text-sm font-medium text-gray-300 mb-4">Hari & Jam</label>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs text-gray-400 mb-1">Warna Hari & Tanggal</label>
                        <div class="flex items-center gap-2">
                            <input type="color" name="datetime_color" value="{{ old('datetime_color', $datetimeColor) }}"
                                class="w-10 h-10 rounded-lg bg-white/10 border border-white/10 cursor-pointer">
                            <input type="text" name="datetime_color_text" value="{{ old('datetime_color', $datetimeColor) }}"
                                class="flex-1 px-3 py-2 rounded-lg bg-white/10 border border-white/10 text-white text-xs focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-400 mb-1">Ukuran Hari & Tanggal (px)</label>
                        <input type="number" name="datetime_size" value="{{ old('datetime_size', $datetimeSize) }}"
                            min="10" max="30"
                            class="w-full px-3 py-2 rounded-lg bg-white/10 border border-white/10 text-white text-xs focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-400 mb-1">Font Hari & Tanggal</label>
                        <select name="datetime_font"
                            class="w-full px-3 py-2 rounded-lg bg-white/10 border border-white/10 text-white text-xs focus:outline-none focus:ring-2 focus:ring-blue-500">
                            @foreach ($fonts as $val => $label)
                                <option value="{{ $val }}" {{ old('datetime_font', $datetimeFont) == $val ? 'selected' : '' }}
                                    class="bg-gray-800">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-400 mb-1">Warna Jam</label>
                        <div class="flex items-center gap-2">
                            <input type="color" name="time_color" value="{{ old('time_color', $timeColor) }}"
                                class="w-10 h-10 rounded-lg bg-white/10 border border-white/10 cursor-pointer">
                            <input type="text" name="time_color_text" value="{{ old('time_color', $timeColor) }}"
                                class="flex-1 px-3 py-2 rounded-lg bg-white/10 border border-white/10 text-white text-xs focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-400 mb-1">Ukuran Jam (px)</label>
                        <input type="number" name="time_size" value="{{ old('time_size', $timeSize) }}"
                            min="10" max="30"
                            class="w-full px-3 py-2 rounded-lg bg-white/10 border border-white/10 text-white text-xs focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-400 mb-1">Font Jam</label>
                        <select name="time_font"
                            class="w-full px-3 py-2 rounded-lg bg-white/10 border border-white/10 text-white text-xs focus:outline-none focus:ring-2 focus:ring-blue-500">
                            @foreach ($fonts as $val => $label)
                                <option value="{{ $val }}" {{ old('time_font', $timeFont) == $val ? 'selected' : '' }}
                                    class="bg-gray-800">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                @error('datetime_color') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                @error('time_color') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                <p class="text-gray-500 text-xs mt-2">Atur warna dan ukuran tampilan hari, tanggal, dan jam.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="glass-card p-6" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.08); border-radius: 20px;">
                    <label class="block text-sm font-medium text-gray-300 mb-2">Foto Latar Belakang (Background)</label>
                    <input type="file" name="bg_image" accept="image/jpeg,image/png,image/jpg,image/gif,image/webp"
                        class="w-full px-4 py-3 rounded-xl bg-white/10 border border-white/10 text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-blue-600 file:text-white file:font-semibold file:text-sm hover:file:bg-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    @error('bg_image') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    <p class="text-gray-500 text-xs mt-2">Upload foto yang akan dipakai sebagai latar halaman utama (max 10MB, format: JPG, PNG, GIF, WEBP).</p>
                    <div class="space-y-2 mt-3">
                        <label class="flex items-center justify-between text-sm text-gray-300">
                            <span>Gelap Overlay</span>
                            <span id="bgOverlayVal" class="font-bold text-blue-400 min-w-[34px] text-right">{{ $bgOverlay }}%</span>
                        </label>
                        <input type="range" name="bg_overlay" min="0" max="90" value="{{ old('bg_overlay', $bgOverlay) }}"
                            class="w-full accent-blue-500"
                            oninput="document.getElementById('bgOverlayVal').textContent = this.value + '%'">
                    </div>
                    @if ($bgImage)
                        <div class="mt-3 p-3 bg-white/5 rounded-xl">
                            <p class="text-xs text-gray-400 mb-2">Background saat ini:</p>
                            <div class="rounded-lg overflow-hidden bg-white/5" style="max-height:120px;">
                                <img src="{{ $bgImage }}" class="w-full h-full object-cover">
                            </div>
                            <label class="mt-2 flex items-center gap-2 text-sm text-red-400 cursor-pointer">
                                <input type="checkbox" name="remove_bg_image" value="1" class="rounded accent-red-500">
                                Hapus background foto (kembali ke warna)
                            </label>
                        </div>
                    @endif
                </div>

                <div class="glass-card p-6" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.08); border-radius: 20px;">
                    <label class="block text-sm font-medium text-gray-300 mb-2">Warna Latar Belakang Halaman</label>
                    <div class="flex items-center gap-3">
                        <input type="color" name="bg_color" value="{{ old('bg_color', $bgColor) }}"
                            class="w-14 h-14 rounded-xl bg-white/10 border border-white/10 cursor-pointer">
                        <input type="text" name="bg_color_text" value="{{ old('bg_color', $bgColor) }}"
                            class="flex-1 px-4 py-3 rounded-xl bg-white/10 border border-white/10 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
                    </div>
                    @error('bg_color') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    <p class="text-gray-500 text-xs mt-2">Warna ini dipakai sebagai latar jika foto background tidak ada.</p>
                </div>

                <div class="glass-card p-6" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.08); border-radius: 20px;">
                    <label class="block text-sm font-medium text-gray-300 mb-2">Warna Latar Belakang Kotak</label>
                    <div class="flex items-center gap-3">
                        <input type="color" name="card_bg_color" value="{{ old('card_bg_color', $cardBgColor) }}"
                            class="w-14 h-14 rounded-xl bg-white/10 border border-white/10 cursor-pointer">
                        <input type="text" name="card_bg_color_text" value="{{ old('card_bg_color', $cardBgColor) }}"
                            class="flex-1 px-4 py-3 rounded-xl bg-white/10 border border-white/10 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
                    </div>
                    @error('card_bg_color') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    <p class="text-gray-500 text-xs mt-2">Pilih warna background kotak-kotak (card).</p>
                </div>

                <div class="glass-card p-6" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.08); border-radius: 20px;">
                    <label class="block text-sm font-medium text-gray-300 mb-2">Jenis Huruf (Font)</label>
                    <select name="font_family"
                        class="w-full px-4 py-3 rounded-xl bg-white/10 border border-white/10 text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        @php $fonts = [
                            'Inter, system-ui, sans-serif' => 'Inter (Default)',
                            'Poppins, sans-serif' => 'Poppins',
                            'Roboto, sans-serif' => 'Roboto',
                            '"Open Sans", sans-serif' => 'Open Sans',
                            'Montserrat, sans-serif' => 'Montserrat',
                            'Lato, sans-serif' => 'Lato',
                            'Nunito, sans-serif' => 'Nunito',
                            'Raleway, sans-serif' => 'Raleway',
                            'Merriweather, serif' => 'Merriweather',
                            '"Times New Roman", serif' => 'Times New Roman',
                        ]; @endphp
                        @foreach ($fonts as $val => $label)
                            <option value="{{ $val }}" {{ old('font_family', $fontFamily) == $val ? 'selected' : '' }}
                                class="bg-gray-800">{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('font_family') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    <p class="text-gray-500 text-xs mt-2">Pilih jenis font untuk teks di halaman.</p>
                </div>
            </div>

            <div class="glass-card p-6" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.08); border-radius: 20px;">
                <label class="block text-sm font-medium text-gray-300 mb-4">Tulisan Statistik</label>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs text-gray-400 mb-1">Warna Label</label>
                        <div class="flex items-center gap-2">
                            <input type="color" name="stat_label_color" value="{{ old('stat_label_color', $statLabelColor) }}"
                                class="w-10 h-10 rounded-lg bg-white/10 border border-white/10 cursor-pointer">
                            <input type="text" name="stat_label_color_text" value="{{ old('stat_label_color', $statLabelColor) }}"
                                class="flex-1 px-3 py-2 rounded-lg bg-white/10 border border-white/10 text-white text-xs focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-400 mb-1">Ukuran Label (px)</label>
                        <div class="flex items-center gap-2">
                            <input type="range" name="stat_label_size" min="10" max="40" value="{{ old('stat_label_size', $statLabelSize) }}"
                                class="flex-1 accent-blue-500"
                                oninput="document.getElementById('labelSizeVal').textContent = this.value + 'px'">
                            <span id="labelSizeVal" class="text-xs font-bold text-blue-400 min-w-[36px]">{{ $statLabelSize }}px</span>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-400 mb-1">Font Label</label>
                        <select name="stat_label_font"
                            class="w-full px-3 py-2 rounded-lg bg-white/10 border border-white/10 text-white text-xs focus:outline-none focus:ring-2 focus:ring-blue-500">
                            @foreach ($fonts as $val => $label)
                                <option value="{{ $val }}" {{ old('stat_label_font', $statLabelFont) == $val ? 'selected' : '' }}
                                    class="bg-gray-800">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-400 mb-1">Warna Angka</label>
                        <div class="flex items-center gap-2">
                            <input type="color" name="stat_value_color" value="{{ old('stat_value_color', $statValueColor) }}"
                                class="w-10 h-10 rounded-lg bg-white/10 border border-white/10 cursor-pointer">
                            <input type="text" name="stat_value_color_text" value="{{ old('stat_value_color', $statValueColor) }}"
                                class="flex-1 px-3 py-2 rounded-lg bg-white/10 border border-white/10 text-white text-xs focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-400 mb-1">Ukuran Angka (px)</label>
                        <div class="flex items-center gap-2">
                            <input type="range" name="stat_value_size" min="16" max="80" value="{{ old('stat_value_size', $statValueSize) }}"
                                class="flex-1 accent-blue-500"
                                oninput="document.getElementById('valueSizeVal').textContent = this.value + 'px'">
                            <span id="valueSizeVal" class="text-xs font-bold text-blue-400 min-w-[36px]">{{ $statValueSize }}px</span>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-400 mb-1">Font Angka</label>
                        <select name="stat_value_font"
                            class="w-full px-3 py-2 rounded-lg bg-white/10 border border-white/10 text-white text-xs focus:outline-none focus:ring-2 focus:ring-blue-500">
                            @foreach ($fonts as $val => $label)
                                <option value="{{ $val }}" {{ old('stat_value_font', $statValueFont) == $val ? 'selected' : '' }}
                                    class="bg-gray-800">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                @error('stat_label_color') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                @error('stat_label_size') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                @error('stat_value_color') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                @error('stat_value_size') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                <p class="text-gray-500 text-xs mt-2">Atur warna, ukuran, dan jenis font tulisan label dan angka di kartu statistik.</p>
            </div>

            <div class="glass-card p-6" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.08); border-radius: 20px;">
                <label class="block text-sm font-medium text-gray-300 mb-4">Judul Bagian (Section Title)</label>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs text-gray-400 mb-1">Warna Judul</label>
                        <div class="flex items-center gap-2">
                            <input type="color" name="section_title_color" value="{{ old('section_title_color', $sectionTitleColor) }}"
                                class="w-10 h-10 rounded-lg bg-white/10 border border-white/10 cursor-pointer">
                            <input type="text" name="section_title_color_text" value="{{ old('section_title_color', $sectionTitleColor) }}"
                                class="flex-1 px-3 py-2 rounded-lg bg-white/10 border border-white/10 text-white text-xs focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-400 mb-1">Ukuran Judul (px)</label>
                        <div class="flex items-center gap-2">
                            <input type="range" name="section_title_size" min="10" max="40" value="{{ old('section_title_size', $sectionTitleSize) }}"
                                class="flex-1 accent-blue-500"
                                oninput="document.getElementById('secTitleSizeVal').textContent = this.value + 'px'">
                            <span id="secTitleSizeVal" class="text-xs font-bold text-blue-400 min-w-[36px]">{{ $sectionTitleSize }}px</span>
                        </div>
                    </div>
                </div>
                @error('section_title_color') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                @error('section_title_size') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                <p class="text-gray-500 text-xs mt-2">Atur warna dan ukuran judul bagian seperti "Grafik Perbandingan Tamu", "Ringkasan Data", dll.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="glass-card p-6" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.08); border-radius: 20px;">
                    <label class="block text-sm font-medium text-gray-300 mb-2">Upload Logo</label>
                    <input type="file" name="logo" accept="image/png,image/jpeg,image/jpg,image/gif,image/webp,image/svg+xml"
                        class="w-full px-4 py-3 rounded-xl bg-white/10 border border-white/10 text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-blue-600 file:text-white file:font-semibold file:text-sm hover:file:bg-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    @error('logo') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    <p class="text-gray-500 text-xs mt-2">Upload gambar logo (max 2MB, format: PNG, JPG, GIF, WEBP, SVG).</p>
                    @if ($logoUrl)
                        <div class="mt-3 flex items-center gap-3 p-3 bg-white/5 rounded-xl">
                            <img src="{{ $logoUrl }}" alt="Preview" style="max-height:40px;max-width:80px;object-fit:contain;">
                            <span class="text-xs text-gray-400">Logo saat ini</span>
                        </div>
                        <label class="mt-2 flex items-center gap-2 text-sm text-red-400 cursor-pointer">
                            <input type="checkbox" name="remove_logo" value="1" class="rounded accent-red-500">
                            Hapus logo
                        </label>
                    @endif
                </div>

                <div class="glass-card p-6" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.08); border-radius: 20px;">
                    <label class="block text-sm font-medium text-gray-300 mb-2">Ukuran Logo (px)</label>
                    <div class="flex items-center gap-4">
                        <input type="range" name="logo_size" min="16" max="200" value="{{ old('logo_size', $logoSize) }}"
                            class="flex-1 accent-blue-500"
                            oninput="document.getElementById('logoSizeVal').textContent = this.value + 'px'">
                        <span id="logoSizeVal" class="text-sm font-bold text-blue-400 min-w-[40px]">{{ $logoSize }}px</span>
                    </div>
                    <input type="hidden" name="logo_size" value="{{ $logoSize }}">
                    @error('logo_size') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    <p class="text-gray-500 text-xs mt-2">Ukuran lebar logo dalam pixel.</p>
                </div>
            </div>

            <div class="glass-card p-6" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.08); border-radius: 20px;">
                <label class="block text-sm font-medium text-gray-300 mb-4">Galeri Kegiatan (Slideshow)</label>
                <input type="file" name="gallery_images[]" multiple accept="image/jpeg,image/png,image/jpg,image/gif,image/webp"
                    class="w-full px-4 py-3 rounded-xl bg-white/10 border border-white/10 text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-blue-600 file:text-white file:font-semibold file:text-sm hover:file:bg-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                @error('gallery_images') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                @error('gallery_images.*') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                <p class="text-gray-500 text-xs mt-2">Upload satu atau beberapa foto kegiatan sekaligus (max 5MB per file, format: JPG, PNG, GIF, WEBP).</p>
                @if (!empty($galleryImages))
                    <div class="mt-3 grid grid-cols-2 sm:grid-cols-4 gap-3">
                        @foreach ($galleryImages as $img)
                        <div class="relative group rounded-lg overflow-hidden bg-white/5" style="aspect-ratio: 4/3;">
                            <img src="{{ $img }}" class="w-full h-full object-cover">
                            <label class="absolute inset-0 bg-black/50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition cursor-pointer">
                                <input type="checkbox" name="remove_gallery_check[]" value="{{ $img }}" class="w-4 h-4 accent-red-500 rounded">
                            </label>
                        </div>
                        @endforeach
                    </div>
                    <label class="mt-2 flex items-center gap-2 text-sm text-red-400 cursor-pointer">
                        <input type="checkbox" name="remove_all_gallery" value="1" class="rounded accent-red-500">
                        Hapus semua foto
                    </label>
                @endif
            </div>

            <div class="glass-card p-6" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.08); border-radius: 20px;">
                <label class="block text-sm font-medium text-gray-300 mb-4">Warna Grafik</label>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs text-gray-400 mb-1">Warna Batang 1 (Tamu Individu)</label>
                        <div class="flex items-center gap-2">
                            <input type="color" name="chart_color_1" value="{{ old('chart_color_1', $chartColor1) }}"
                                class="w-10 h-10 rounded-lg bg-white/10 border border-white/10 cursor-pointer">
                            <input type="text" name="chart_color_1_text" value="{{ old('chart_color_1', $chartColor1) }}"
                                class="flex-1 px-3 py-2 rounded-lg bg-white/10 border border-white/10 text-white text-xs focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-400 mb-1">Warna Batang 2 (Rombongan)</label>
                        <div class="flex items-center gap-2">
                            <input type="color" name="chart_color_2" value="{{ old('chart_color_2', $chartColor2) }}"
                                class="w-10 h-10 rounded-lg bg-white/10 border border-white/10 cursor-pointer">
                            <input type="text" name="chart_color_2_text" value="{{ old('chart_color_2', $chartColor2) }}"
                                class="flex-1 px-3 py-2 rounded-lg bg-white/10 border border-white/10 text-white text-xs focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-400 mb-1">Warna Batang 3 (Anggota Rombongan)</label>
                        <div class="flex items-center gap-2">
                            <input type="color" name="chart_color_3" value="{{ old('chart_color_3', $chartColor3) }}"
                                class="w-10 h-10 rounded-lg bg-white/10 border border-white/10 cursor-pointer">
                            <input type="text" name="chart_color_3_text" value="{{ old('chart_color_3', $chartColor3) }}"
                                class="flex-1 px-3 py-2 rounded-lg bg-white/10 border border-white/10 text-white text-xs focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-400 mb-1">Warna Diagram Lingkaran 1</label>
                        <div class="flex items-center gap-2">
                            <input type="color" name="chart_pie_color_1" value="{{ old('chart_pie_color_1', $chartPieColor1) }}"
                                class="w-10 h-10 rounded-lg bg-white/10 border border-white/10 cursor-pointer">
                            <input type="text" name="chart_pie_color_1_text" value="{{ old('chart_pie_color_1', $chartPieColor1) }}"
                                class="flex-1 px-3 py-2 rounded-lg bg-white/10 border border-white/10 text-white text-xs focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-400 mb-1">Warna Diagram Lingkaran 2</label>
                        <div class="flex items-center gap-2">
                            <input type="color" name="chart_pie_color_2" value="{{ old('chart_pie_color_2', $chartPieColor2) }}"
                                class="w-10 h-10 rounded-lg bg-white/10 border border-white/10 cursor-pointer">
                            <input type="text" name="chart_pie_color_2_text" value="{{ old('chart_pie_color_2', $chartPieColor2) }}"
                                class="flex-1 px-3 py-2 rounded-lg bg-white/10 border border-white/10 text-white text-xs focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                </div>
                <div class="mt-4 pt-4 border-t border-white/10">
                    <label class="block text-sm font-medium text-gray-300 mb-3">Tulisan Grafik</label>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs text-gray-400 mb-1">Warna Label Sumbu</label>
                            <div class="flex items-center gap-2">
                                <input type="text" name="chart_label_color" value="{{ old('chart_label_color', $chartLabelColor) }}"
                                    placeholder="rgba(255,255,255,0.5)"
                                    class="flex-1 px-3 py-2 rounded-lg bg-white/10 border border-white/10 text-white text-xs focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs text-gray-400 mb-1">Ukuran Label Sumbu (px)</label>
                            <input type="number" name="chart_label_size" value="{{ old('chart_label_size', $chartLabelSize) }}"
                                min="8" max="30"
                                class="w-full px-3 py-2 rounded-lg bg-white/10 border border-white/10 text-white text-xs focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-xs text-gray-400 mb-1">Warna Legenda</label>
                            <div class="flex items-center gap-2">
                                <input type="text" name="chart_legend_color" value="{{ old('chart_legend_color', $chartLegendColor) }}"
                                    placeholder="rgba(255,255,255,0.7)"
                                    class="flex-1 px-3 py-2 rounded-lg bg-white/10 border border-white/10 text-white text-xs focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs text-gray-400 mb-1">Ukuran Legenda (px)</label>
                            <input type="number" name="chart_legend_size" value="{{ old('chart_legend_size', $chartLegendSize) }}"
                                min="8" max="30"
                                class="w-full px-3 py-2 rounded-lg bg-white/10 border border-white/10 text-white text-xs focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                </div>
                @error('chart_color_1') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                @error('chart_color_2') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                @error('chart_color_3') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                @error('chart_pie_color_1') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                @error('chart_pie_color_2') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                @error('chart_label_color') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                @error('chart_label_size') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                @error('chart_legend_color') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                @error('chart_legend_size') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                <p class="text-gray-500 text-xs mt-2">Atur warna grafik batang, diagram lingkaran, dan tulisan pada grafik.</p>
            </div>

            <div class="glass-card p-6" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.08); border-radius: 20px;">
                <label class="block text-sm font-medium text-gray-300 mb-2">Link YouTube</label>
                <input type="url" name="youtube_url" value="{{ old('youtube_url', $youtubeUrl) }}"
                    placeholder="https://www.youtube.com/watch?v=..."
                    class="w-full px-4 py-3 rounded-xl bg-white/10 border border-white/10 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                @error('youtube_url') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                <p class="text-gray-500 text-xs mt-2">Link YouTube yang akan ditampilkan di halaman utama.</p>
            </div>

            <div class="glass-card p-6" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.08); border-radius: 20px;">
                <label class="block text-sm font-medium text-gray-300 mb-4">Teks Berjalan</label>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mb-3">
                    <div>
                        <label class="block text-xs text-gray-400 mb-1">Warna Teks</label>
                        <div class="flex items-center gap-2">
                            <input type="color" name="running_text_color" value="{{ old('running_text_color', $runningTextColor) }}"
                                class="w-10 h-10 rounded-lg bg-white/10 border border-white/10 cursor-pointer">
                            <input type="text" name="running_text_color_text" value="{{ old('running_text_color', $runningTextColor) }}"
                                class="flex-1 px-3 py-2 rounded-lg bg-white/10 border border-white/10 text-white text-xs focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        @error('running_text_color') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs text-gray-400 mb-1">Ukuran Teks (px)</label>
                        <input type="number" name="running_text_size" value="{{ old('running_text_size', $runningTextSize) }}"
                            min="10" max="40"
                            class="w-full px-3 py-2 rounded-lg bg-white/10 border border-white/10 text-white text-xs focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('running_text_size') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs text-gray-400 mb-1">Jenis Font</label>
                        <select name="running_text_font"
                            class="w-full px-3 py-2 rounded-lg bg-white/10 border border-white/10 text-white text-xs focus:outline-none focus:ring-2 focus:ring-blue-500">
                            @foreach ($fonts as $val => $label)
                                <option value="{{ $val }}" {{ old('running_text_font', $runningTextFont) == $val ? 'selected' : '' }}
                                    class="bg-gray-800">{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('running_text_font') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
                <textarea name="running_text" rows="4"
                    placeholder="Masukkan teks berjalan..."
                    class="w-full px-4 py-3 rounded-xl bg-white/10 border border-white/10 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ old('running_text', $runningText) }}</textarea>
                @error('running_text') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                <p class="text-gray-500 text-xs mt-2">Teks yang akan berjalan dari bawah ke atas di halaman utama.</p>
            </div>

            <div class="glass-card p-6" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.08); border-radius: 20px;">
                <label class="block text-sm font-medium text-gray-300 mb-4">Berita Terkini (RSS Feed)</label>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mb-3">
                    <div>
                        <label class="block text-xs text-gray-400 mb-1">Warna Teks Berita</label>
                        <div class="flex items-center gap-2">
                            <input type="color" name="news_color" value="{{ old('news_color', $newsColor) }}"
                                class="w-10 h-10 rounded-lg bg-white/10 border border-white/10 cursor-pointer">
                            <input type="text" name="news_color_text" value="{{ old('news_color', $newsColor) }}"
                                class="flex-1 px-3 py-2 rounded-lg bg-white/10 border border-white/10 text-white text-xs focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        @error('news_color') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs text-gray-400 mb-1">Ukuran Teks (px)</label>
                        <input type="number" name="news_size" value="{{ old('news_size', $newsSize) }}"
                            min="10" max="40"
                            class="w-full px-3 py-2 rounded-lg bg-white/10 border border-white/10 text-white text-xs focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('news_size') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs text-gray-400 mb-1">Jenis Font</label>
                        <select name="news_font"
                            class="w-full px-3 py-2 rounded-lg bg-white/10 border border-white/10 text-white text-xs focus:outline-none focus:ring-2 focus:ring-blue-500">
                            @foreach ($fonts as $val => $label)
                                <option value="{{ $val }}" {{ old('news_font', $newsFont) == $val ? 'selected' : '' }}
                                    class="bg-gray-800">{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('news_font') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs text-gray-400 mb-1">Kecepatan Animasi (detik)</label>
                        <input type="number" name="news_speed" value="{{ old('news_speed', $newsSpeed) }}"
                            min="10" max="300"
                            class="w-full px-3 py-2 rounded-lg bg-white/10 border border-white/10 text-white text-xs focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('news_speed') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
                <p class="text-gray-500 text-xs mt-2">Berita diambil otomatis dari RSS feed <span class="text-blue-400">minhajurrosyidin.com</span>. Atur warna, ukuran, font, dan kecepatan animasi teks berjalan.</p>
            </div>

            <button type="submit"
                class="w-full py-3 px-6 rounded-xl bg-gradient-to-r from-blue-600 to-purple-600 text-white font-semibold hover:from-blue-500 hover:to-purple-500 transition">
                Simpan Pengaturan
            </button>
        </form>
    </div>

    <script>
        function syncColorPicker(pickerName, textName) {
            const picker = document.querySelector(`input[name="${pickerName}"]`);
            const text = document.querySelector(`input[name="${textName}"]`);
            if (picker && text) {
                picker.addEventListener('input', () => text.value = picker.value);
                text.addEventListener('input', () => {
                    if (/^#[0-9a-f]{6}$/i.test(text.value)) picker.value = text.value;
                });
            }
        }
        syncColorPicker('bg_color', 'bg_color_text');
        syncColorPicker('card_bg_color', 'card_bg_color_text');
        syncColorPicker('stat_label_color', 'stat_label_color_text');
        syncColorPicker('stat_value_color', 'stat_value_color_text');
        syncColorPicker('section_title_color', 'section_title_color_text');
        syncColorPicker('running_text_color', 'running_text_color_text');
        syncColorPicker('chart_color_1', 'chart_color_1_text');
        syncColorPicker('chart_color_2', 'chart_color_2_text');
        syncColorPicker('chart_color_3', 'chart_color_3_text');
        syncColorPicker('chart_pie_color_1', 'chart_pie_color_1_text');
        syncColorPicker('chart_pie_color_2', 'chart_pie_color_2_text');
        syncColorPicker('subtitle_color', 'subtitle_color_text');
        syncColorPicker('datetime_color', 'datetime_color_text');
        syncColorPicker('time_color', 'time_color_text');
        syncColorPicker('news_color', 'news_color_text');
        const rangeLogo = document.querySelector('input[name="logo_size"][type="range"]');
        const hiddenLogo = document.querySelector('input[name="logo_size"][type="hidden"]');
        if (rangeLogo && hiddenLogo) {
            rangeLogo.addEventListener('input', () => hiddenLogo.value = rangeLogo.value);
        }
    </script>
</body>
</html>