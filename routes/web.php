<?php

use App\Http\Controllers\LaporanKamarTerisiExportController;
use App\Http\Controllers\PortalController;
use Illuminate\Support\Facades\Route;
use App\Models\Tamu;
use App\Models\TamuRombongan;
use App\Models\Pengaturan;

Route::get('/', function () {
    $totalTamu = Tamu::count();
    $totalRombongan = TamuRombongan::count();
    $totalAnggotaRombongan = TamuRombongan::sum('jumlah_tamu');

    $siteTitle       = Pengaturan::getValue('site_title', 'PONDPES MINHAAJURROSYIDIIN');
    $subtitleText    = Pengaturan::getValue('subtitle_text', 'NAMA : APLIKASI MANAGEMEN PONDOK');
    $youtubeUrl      = Pengaturan::getValue('youtube_url', '');
    $runningText     = Pengaturan::getValue('running_text', '');
    $bgColor         = Pengaturan::getValue('bg_color', '#0f172a');
    $bgImage         = Pengaturan::getValue('bg_image', '');
    $bgOverlay       = Pengaturan::getValue('bg_overlay', '45');
    $fontFamily      = Pengaturan::getValue('font_family', 'Inter, system-ui, sans-serif');
    $logoUrl         = Pengaturan::getValue('logo_url', '');
    $logoSize        = Pengaturan::getValue('logo_size', '48');
    $cardBgColor     = Pengaturan::getValue('card_bg_color', 'rgba(255,255,255,0.05)');
    $statLabelColor    = Pengaturan::getValue('stat_label_color', '#9ca3af');
    $statLabelSize     = Pengaturan::getValue('stat_label_size', '14');
    $statLabelFont     = Pengaturan::getValue('stat_label_font', 'Inter, system-ui, sans-serif');
    $statValueColor    = Pengaturan::getValue('stat_value_color', '#ffffff');
    $statValueSize     = Pengaturan::getValue('stat_value_size', '36');
    $statValueFont     = Pengaturan::getValue('stat_value_font', 'Inter, system-ui, sans-serif');
    $sectionTitleColor = Pengaturan::getValue('section_title_color', '#ffffff');
    $sectionTitleSize  = Pengaturan::getValue('section_title_size', '18');
    $runningTextColor  = Pengaturan::getValue('running_text_color', '#e5e7eb');
    $chartColor1       = Pengaturan::getValue('chart_color_1', '#3b82f6');
    $chartColor2       = Pengaturan::getValue('chart_color_2', '#34d399');
    $chartColor3       = Pengaturan::getValue('chart_color_3', '#8b5cf6');
    $chartPieColor1    = Pengaturan::getValue('chart_pie_color_1', '#3b82f6');
    $chartPieColor2    = Pengaturan::getValue('chart_pie_color_2', '#8b5cf6');
    $chartLabelColor   = Pengaturan::getValue('chart_label_color', 'rgba(255,255,255,0.5)');
    $chartLabelSize    = Pengaturan::getValue('chart_label_size', '12');
    $chartLegendColor  = Pengaturan::getValue('chart_legend_color', 'rgba(255,255,255,0.7)');
    $chartLegendSize   = Pengaturan::getValue('chart_legend_size', '13');
    $runningTextSize   = Pengaturan::getValue('running_text_size', '14');
    $runningTextFont   = Pengaturan::getValue('running_text_font', 'Inter, system-ui, sans-serif');
    $subtitleColor     = Pengaturan::getValue('subtitle_color', '#ef4444');
    $subtitleSize      = Pengaturan::getValue('subtitle_size', '16');
    $subtitleFont      = Pengaturan::getValue('subtitle_font', 'Inter, system-ui, sans-serif');
    $datetimeColor     = Pengaturan::getValue('datetime_color', '#9ca3af');
    $datetimeSize      = Pengaturan::getValue('datetime_size', '14');
    $datetimeFont      = Pengaturan::getValue('datetime_font', 'Inter, system-ui, sans-serif');
    $timeColor         = Pengaturan::getValue('time_color', '#6b7280');
    $timeSize          = Pengaturan::getValue('time_size', '12');
    $timeFont          = Pengaturan::getValue('time_font', 'Inter, system-ui, sans-serif');
    $galleryImages     = json_decode(Pengaturan::getValue('gallery_images', '[]'), true) ?? [];
    $newsColor         = Pengaturan::getValue('news_color', '#e5e7eb');
    $newsSize          = Pengaturan::getValue('news_size', '14');
    $newsFont          = Pengaturan::getValue('news_font', 'Inter, system-ui, sans-serif');
    $newsSpeed         = Pengaturan::getValue('news_speed', '60');

    $newsTitles = [];
    try {
        $ctx = stream_context_create([
            'http' => ['timeout' => 4, 'ignore_errors' => true],
            'ssl'  => ['verify_peer' => false, 'verify_peer_name' => false],
        ]);
        $rssXml = @file_get_contents('https://www.minhajurrosyidin.com/feeds/posts/default?alt=rss', false, $ctx);
        if ($rssXml !== false) {
            $rss = @simplexml_load_string($rssXml, 'SimpleXMLElement', LIBXML_NOCDATA);
            if ($rss && isset($rss->channel->item)) {
                foreach ($rss->channel->item as $item) {
                    $newsTitles[] = (string) $item->title;
                }
            }
        }
    } catch (\Exception $e) {
        $newsTitles = [];
    }

    return view('welcome', compact(
        'totalTamu', 'totalRombongan', 'totalAnggotaRombongan',
        'siteTitle', 'subtitleText', 'youtubeUrl', 'runningText',
        'bgColor', 'bgImage', 'bgOverlay', 'fontFamily', 'logoUrl', 'logoSize', 'cardBgColor',
        'statLabelColor', 'statLabelSize', 'statLabelFont', 'statValueColor', 'statValueSize', 'statValueFont',
        'sectionTitleColor', 'sectionTitleSize', 'runningTextColor',
        'chartColor1', 'chartColor2', 'chartColor3',
        'chartPieColor1', 'chartPieColor2',
        'chartLabelColor', 'chartLabelSize', 'chartLegendColor', 'chartLegendSize',
        'runningTextSize', 'runningTextFont',
        'subtitleColor', 'subtitleSize', 'subtitleFont',
        'datetimeColor', 'datetimeSize', 'datetimeFont',
        'timeColor', 'timeSize', 'timeFont',
        'galleryImages', 'newsTitles', 'newsColor', 'newsSize', 'newsFont', 'newsSpeed'
    ));
});

/*
|--------------------------------------------------------------------------
| LOGIN API RESPONSE
|--------------------------------------------------------------------------
*/

Route::get('/login', function () {

    return response()->json([

        'success' => false,

        'message' => 'Silakan login terlebih dahulu',

    ], 401);

})->name('login');

/*
|--------------------------------------------------------------------------
| NFC SCAN PAGE
|--------------------------------------------------------------------------
*/

Route::get('/nfc-scan', function () {

    return view('nfc-scan');

});

use SimpleSoftwareIO\QrCode\Facades\QrCode as QrCodeFacade;

Route::get('/tamus/{tamu}/id-card', function (Tamu $tamu) {

    return view('id-card', compact('tamu'));

})->name('id-card')->middleware('auth');

use App\Models\Qrcode;

Route::get('/qrcodes/{qrcode}/card', function (Qrcode $qrcode) {

    return view('qrcode-card', compact('qrcode'));

})->name('qrcode-card')->middleware('auth');

Route::get('/qrcodes/print-all', function (\Illuminate\Http\Request $request) {

    $page = (int) $request->query('page', 1);
    $perPage = 1;

    $qrcodes = Qrcode::where('status', 'aktif')
        ->orderBy('created_at', 'desc')
        ->take($perPage * $page)
        ->get();

    return view('qrcode-print-all', compact('qrcodes', 'page', 'perPage'));

})->name('qrcode-print-all')->middleware('auth');

use App\Models\AntrianMakan;
use App\Models\JadwalMakan;

Route::get('/antrian-makan/print', function () {

    $jadwal = JadwalMakan::where('is_active', true)
        ->whereTime('jam_mulai', '<=', now())
        ->whereTime('jam_selesai', '>=', now())
        ->first();

    if (!$jadwal) {
        $jadwal = JadwalMakan::where('is_active', true)->first();
    }

    $antrians = collect();
    if ($jadwal) {
        $antrians = AntrianMakan::with('santri', 'tamu')
            ->where('jadwal_makan_id', $jadwal->id)
            ->whereDate('scanned_at', now()->format('Y-m-d'))
            ->orderBy('scanned_at')
            ->get();
    }

    return view('antrian-makan-print', compact('jadwal', 'antrians'));

})->name('antrian-makan-print')->middleware('auth');

Route::get('/antrian-makan/nfc-scan', function () {

    return view('nfc-scan-antrian');

})->name('antrian-makan-nfc-scan')->middleware('auth');

Route::get('/pengaturan', function () {
    $siteTitle       = Pengaturan::getValue('site_title', 'PONDPES MINHAAJURROSYIDIIN');
    $subtitleText    = Pengaturan::getValue('subtitle_text', 'NAMA : APLIKASI MANAGEMEN PONDOK');
    $youtubeUrl      = Pengaturan::getValue('youtube_url', '');
    $runningText     = Pengaturan::getValue('running_text', '');
    $bgColor         = Pengaturan::getValue('bg_color', '#0f172a');
    $bgImage         = Pengaturan::getValue('bg_image', '');
    $bgOverlay       = Pengaturan::getValue('bg_overlay', '45');
    $fontFamily      = Pengaturan::getValue('font_family', 'Inter, system-ui, sans-serif');
    $logoUrl         = Pengaturan::getValue('logo_url', '');
    $logoSize        = Pengaturan::getValue('logo_size', '48');
    $cardBgColor     = Pengaturan::getValue('card_bg_color', 'rgba(255,255,255,0.05)');
    $statLabelColor    = Pengaturan::getValue('stat_label_color', '#9ca3af');
    $statLabelSize     = Pengaturan::getValue('stat_label_size', '14');
    $statLabelFont     = Pengaturan::getValue('stat_label_font', 'Inter, system-ui, sans-serif');
    $statValueColor    = Pengaturan::getValue('stat_value_color', '#ffffff');
    $statValueSize     = Pengaturan::getValue('stat_value_size', '36');
    $statValueFont     = Pengaturan::getValue('stat_value_font', 'Inter, system-ui, sans-serif');
    $sectionTitleColor = Pengaturan::getValue('section_title_color', '#ffffff');
    $sectionTitleSize  = Pengaturan::getValue('section_title_size', '18');
    $runningTextColor  = Pengaturan::getValue('running_text_color', '#e5e7eb');
    $chartColor1       = Pengaturan::getValue('chart_color_1', '#3b82f6');
    $chartColor2       = Pengaturan::getValue('chart_color_2', '#34d399');
    $chartColor3       = Pengaturan::getValue('chart_color_3', '#8b5cf6');
    $chartPieColor1    = Pengaturan::getValue('chart_pie_color_1', '#3b82f6');
    $chartPieColor2    = Pengaturan::getValue('chart_pie_color_2', '#8b5cf6');
    $chartLabelColor   = Pengaturan::getValue('chart_label_color', 'rgba(255,255,255,0.5)');
    $chartLabelSize    = Pengaturan::getValue('chart_label_size', '12');
    $chartLegendColor  = Pengaturan::getValue('chart_legend_color', 'rgba(255,255,255,0.7)');
    $chartLegendSize   = Pengaturan::getValue('chart_legend_size', '13');
    $runningTextSize   = Pengaturan::getValue('running_text_size', '14');
    $runningTextFont   = Pengaturan::getValue('running_text_font', 'Inter, system-ui, sans-serif');
    $subtitleColor     = Pengaturan::getValue('subtitle_color', '#ef4444');
    $subtitleSize      = Pengaturan::getValue('subtitle_size', '16');
    $subtitleFont      = Pengaturan::getValue('subtitle_font', 'Inter, system-ui, sans-serif');
    $datetimeColor     = Pengaturan::getValue('datetime_color', '#9ca3af');
    $datetimeSize      = Pengaturan::getValue('datetime_size', '14');
    $datetimeFont      = Pengaturan::getValue('datetime_font', 'Inter, system-ui, sans-serif');
    $timeColor         = Pengaturan::getValue('time_color', '#6b7280');
    $timeSize          = Pengaturan::getValue('time_size', '12');
    $timeFont          = Pengaturan::getValue('time_font', 'Inter, system-ui, sans-serif');
    $galleryImages     = json_decode(Pengaturan::getValue('gallery_images', '[]'), true) ?? [];
    $newsColor         = Pengaturan::getValue('news_color', '#e5e7eb');
    $newsSize          = Pengaturan::getValue('news_size', '14');
    $newsFont          = Pengaturan::getValue('news_font', 'Inter, system-ui, sans-serif');
    $newsSpeed         = Pengaturan::getValue('news_speed', '60');
    return view('pengaturan', compact(
        'siteTitle', 'subtitleText', 'youtubeUrl', 'runningText',
        'bgColor', 'bgImage', 'bgOverlay', 'fontFamily', 'logoUrl', 'logoSize', 'cardBgColor',
        'statLabelColor', 'statLabelSize', 'statLabelFont', 'statValueColor', 'statValueSize', 'statValueFont',
        'sectionTitleColor', 'sectionTitleSize', 'runningTextColor',
        'chartColor1', 'chartColor2', 'chartColor3',
        'chartPieColor1', 'chartPieColor2',
        'chartLabelColor', 'chartLabelSize', 'chartLegendColor', 'chartLegendSize',
        'runningTextSize', 'runningTextFont',
        'subtitleColor', 'subtitleSize', 'subtitleFont',
        'datetimeColor', 'datetimeSize', 'datetimeFont',
        'timeColor', 'timeSize', 'timeFont',
        'galleryImages', 'newsColor', 'newsSize', 'newsFont', 'newsSpeed'
    ));
})->name('pengaturan');

Route::post('/pengaturan', function (\Illuminate\Http\Request $request) {
    $request->validate([
        'site_title'      => 'nullable|string|max:255',
        'subtitle_text'   => 'nullable|string|max:255',
        'youtube_url'     => 'nullable|url',
        'running_text'    => 'nullable|string',
        'bg_color'        => 'nullable|string|max:20',
        'card_bg_color'   => 'nullable|string|max:100',
        'bg_image'        => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
        'remove_bg_image' => 'nullable|boolean',
        'bg_overlay'      => 'nullable|integer|min:0|max:90',
        'font_family'     => 'nullable|string|max:255',
        'logo'            => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,svg|max:2048',
        'remove_logo'     => 'nullable|boolean',
        'logo_size'       => 'nullable|integer|min:16|max:200',
        'stat_label_color'   => 'nullable|string|max:20',
        'stat_label_size'    => 'nullable|integer|min:10|max:40',
        'stat_label_font'    => 'nullable|string|max:255',
        'stat_value_color'   => 'nullable|string|max:20',
        'stat_value_size'    => 'nullable|integer|min:16|max:80',
        'stat_value_font'    => 'nullable|string|max:255',
        'section_title_color' => 'nullable|string|max:20',
        'section_title_size'  => 'nullable|integer|min:10|max:40',
        'running_text_color'  => 'nullable|string|max:20',
        'chart_color_1'       => 'nullable|string|max:20',
        'chart_color_2'       => 'nullable|string|max:20',
        'chart_color_3'       => 'nullable|string|max:20',
        'chart_pie_color_1'   => 'nullable|string|max:20',
        'chart_pie_color_2'   => 'nullable|string|max:20',
        'chart_label_color'   => 'nullable|string|max:50',
        'chart_label_size'    => 'nullable|integer|min:8|max:30',
        'chart_legend_color'  => 'nullable|string|max:50',
        'chart_legend_size'   => 'nullable|integer|min:8|max:30',
        'running_text_size'   => 'nullable|integer|min:10|max:40',
        'running_text_font'   => 'nullable|string|max:255',
        'subtitle_color'      => 'nullable|string|max:20',
        'subtitle_size'       => 'nullable|integer|min:10|max:40',
        'subtitle_font'       => 'nullable|string|max:255',
        'datetime_color'      => 'nullable|string|max:20',
        'datetime_size'       => 'nullable|integer|min:10|max:30',
        'datetime_font'       => 'nullable|string|max:255',
        'time_color'          => 'nullable|string|max:20',
        'time_size'           => 'nullable|integer|min:10|max:30',
        'time_font'           => 'nullable|string|max:255',
        'gallery_images'     => 'nullable|array',
        'gallery_images.*'   => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        'remove_gallery_check' => 'nullable|array',
        'remove_gallery_check.*' => 'nullable|string|max:500',
        'remove_all_gallery'  => 'nullable|boolean',
        'news_color'          => 'nullable|string|max:20',
        'news_size'           => 'nullable|integer|min:10|max:40',
        'news_font'           => 'nullable|string|max:255',
        'news_speed'          => 'nullable|integer|min:10|max:300',
    ]);

    Pengaturan::setValue('site_title',        $request->site_title);
    Pengaturan::setValue('subtitle_text',     $request->subtitle_text);
    Pengaturan::setValue('subtitle_color',    $request->subtitle_color);
    Pengaturan::setValue('subtitle_size',     $request->subtitle_size);
    Pengaturan::setValue('subtitle_font',     $request->subtitle_font);
    Pengaturan::setValue('youtube_url',       $request->youtube_url);
    Pengaturan::setValue('running_text',      $request->running_text);
    Pengaturan::setValue('bg_color',          $request->bg_color);
    Pengaturan::setValue('card_bg_color',     $request->card_bg_color);
    Pengaturan::setValue('font_family',       $request->font_family);
    Pengaturan::setValue('stat_label_color',  $request->stat_label_color);
    Pengaturan::setValue('stat_label_size',   $request->stat_label_size);
    Pengaturan::setValue('stat_label_font',   $request->stat_label_font);
    Pengaturan::setValue('stat_value_color',  $request->stat_value_color);
    Pengaturan::setValue('stat_value_size',   $request->stat_value_size);
    Pengaturan::setValue('stat_value_font',   $request->stat_value_font);
    Pengaturan::setValue('section_title_color', $request->section_title_color);
    Pengaturan::setValue('section_title_size',  $request->section_title_size);
    Pengaturan::setValue('running_text_color',  $request->running_text_color);
    Pengaturan::setValue('running_text_size',   $request->running_text_size);
    Pengaturan::setValue('running_text_font',   $request->running_text_font);
    Pengaturan::setValue('datetime_color',    $request->datetime_color);
    Pengaturan::setValue('datetime_size',     $request->datetime_size);
    Pengaturan::setValue('datetime_font',     $request->datetime_font);
    Pengaturan::setValue('time_color',        $request->time_color);
    Pengaturan::setValue('time_size',         $request->time_size);
    Pengaturan::setValue('time_font',         $request->time_font);
    Pengaturan::setValue('chart_color_1',     $request->chart_color_1);
    Pengaturan::setValue('chart_color_2',     $request->chart_color_2);
    Pengaturan::setValue('chart_color_3',     $request->chart_color_3);
    Pengaturan::setValue('chart_pie_color_1', $request->chart_pie_color_1);
    Pengaturan::setValue('chart_pie_color_2', $request->chart_pie_color_2);
    Pengaturan::setValue('chart_label_color', $request->chart_label_color);
    Pengaturan::setValue('chart_label_size',  $request->chart_label_size);
    Pengaturan::setValue('chart_legend_color', $request->chart_legend_color);
    Pengaturan::setValue('chart_legend_size',  $request->chart_legend_size);
    Pengaturan::setValue('news_color',        $request->news_color);
    Pengaturan::setValue('news_size',         $request->news_size);
    Pengaturan::setValue('news_font',         $request->news_font);
    Pengaturan::setValue('news_speed',        $request->news_speed);

    if ($request->boolean('remove_logo')) {
        Pengaturan::setValue('logo_url', '');
    }

    if ($request->hasFile('logo')) {
        $path = $request->file('logo')->store('logos', 'public');
        Pengaturan::setValue('logo_url', '/storage/' . $path);
    }

    Pengaturan::setValue('logo_size', $request->logo_size ?? '48');

    Pengaturan::setValue('bg_overlay', $request->bg_overlay ?? '45');

    if ($request->boolean('remove_bg_image')) {
        Pengaturan::setValue('bg_image', '');
    }

    if ($request->hasFile('bg_image')) {
        $path = $request->file('bg_image')->store('backgrounds', 'public');
        Pengaturan::setValue('bg_image', '/storage/' . $path);
    }

    $gallery = json_decode(Pengaturan::getValue('gallery_images', '[]'), true) ?? [];

    if ($request->boolean('remove_all_gallery')) {
        $gallery = [];
    } elseif ($request->has('remove_gallery_check')) {
        $gallery = array_values(array_filter($gallery, fn($img) => !in_array($img, $request->remove_gallery_check)));
    }

    if ($request->hasFile('gallery_images')) {
        foreach ($request->file('gallery_images') as $file) {
            if ($file && $file->isValid()) {
                $path = $file->store('gallery', 'public');
                $gallery[] = '/storage/' . $path;
            }
        }
    }

    Pengaturan::setValue('gallery_images', json_encode($gallery));

    return redirect()->route('pengaturan')->with('success', 'Pengaturan berhasil disimpan.');
});

use App\Models\BookingKunjungan;

Route::get('/booking-kunjungans/laporan', function () {

    $bookings = BookingKunjungan::with('tamuRombongan')->orderBy('created_at', 'desc')->get();

    $tanggalAwal = $bookings->min('created_at')?->format('d M Y') ?? '-';
    $tanggalAkhir = $bookings->max('created_at')?->format('d M Y') ?? '-';

    $totalBooking = $bookings->count();
    $totalTamu = $bookings->sum('total_tamu');
    $totalLaki = $bookings->sum('jumlah_laki_dewasa');
    $totalWanita = $bookings->sum('jumlah_wanita_dewasa');
    $totalAnak = $bookings->sum('jumlah_anak_anak');

    return view('laporan-booking', compact(
        'bookings', 'tanggalAwal', 'tanggalAkhir',
        'totalBooking', 'totalTamu', 'totalLaki', 'totalWanita', 'totalAnak'
    ));

})->name('laporan-booking')->middleware('auth');

use App\Models\ChecklistKebersihan;
use App\Models\KelompokKebersihan;
use Carbon\Carbon;

Route::get('/checklist-kebersihan/laporan', function (\Illuminate\Http\Request $request) {

    $periode = $request->query('periode', 'harian');
    $tanggal = $request->query('tanggal', now()->format('Y-m-d'));
    $kelompok = $request->query('kelompok', '');

    $date = Carbon::parse($tanggal);

    switch ($periode) {
        case 'mingguan':
            $start = $date->copy()->startOfWeek();
            $end = $date->copy()->endOfWeek();
            break;
        case 'bulanan':
            $start = $date->copy()->startOfMonth();
            $end = $date->copy()->endOfMonth();
            break;
        default:
            $start = $date->copy()->startOfDay();
            $end = $date->copy()->endOfDay();
    }

    $query = ChecklistKebersihan::with(['kelompok', 'items.item.fasilitas'])
        ->whereBetween('tanggal', [$start->toDateString(), $end->toDateString()]);

    if ($kelompok) {
        $query->where('kelompok_kebersihan_id', $kelompok);
    }

    $checklists = $query->orderBy('kelompok_kebersihan_id')->orderBy('tanggal')->get();

    $perBidang = $checklists->groupBy('kelompok_kebersihan_id');

    $kelompokList = KelompokKebersihan::orderBy('nama')->get();

    // KOLOM HARI (Senin - Minggu) / HARI DALAM PERIODE
    $days = [];
    if ($periode === 'harian') {
        $days[] = [
            'date' => $tanggal,
            'wd' => $date->translatedFormat('l'),
            'label' => $date->translatedFormat('l, d M Y'),
        ];
    } elseif ($periode === 'bulanan') {
        for ($i = 1; $i <= $end->day; $i++) {
            $d = $start->copy()->day($i);
            $days[] = [
                'date' => $d->toDateString(),
                'wd' => $d->translatedFormat('l'),
                'label' => $d->translatedFormat('d M'),
            ];
        }
    } else {
        for ($i = 0; $i < 7; $i++) {
            $d = $start->copy()->addDays($i);
            $days[] = [
                'date' => $d->toDateString(),
                'wd' => $d->translatedFormat('l'),
                'label' => $d->translatedFormat('d M Y'),
            ];
        }
    }

    // MATRIKS: bidang x hari
    $matrix = [];
    foreach ($checklists as $c) {
        $matrix[$c->kelompok_kebersihan_id][$c->tanggal->format('Y-m-d')] = $c;
    }

    // Rata-rata per bidang
    $bidangSummary = [];
    foreach ($perBidang as $kelompokId => $list) {
        $jmlBersih = $list->sum(fn ($c) => $c->items->where('is_checked', true)->count());
        $jmlItem = $list->sum(fn ($c) => $c->items->count());
        $nilai = $jmlItem > 0 ? round(($jmlBersih / $jmlItem) * 100, 1) : 0;
        $bidangSummary[$kelompokId] = ['bersih' => $jmlBersih, 'item' => $jmlItem, 'pct' => $nilai];
    }

    $totalBidang = $perBidang->count();
    $totalChecklist = $checklists->count();
    $totalItem = $checklists->sum(fn ($c) => $c->items->count());
    $totalBersih = $checklists->sum(fn ($c) => $c->items->where('is_checked', true)->count());
    $persentase = $totalItem > 0 ? round(($totalBersih / $totalItem) * 100, 1) : 0;

    $periodeLabel = match ($periode) {
        'mingguan' => 'Laporan Mingguan',
        'bulanan' => 'Laporan Bulanan',
        default => 'Laporan Harian',
    };

    return view('laporan-kebersihan', compact(
        'checklists', 'perBidang', 'matrix', 'days', 'bidangSummary',
        'periode', 'tanggal', 'kelompok', 'kelompokList',
        'start', 'end', 'totalBidang', 'totalChecklist', 'totalItem', 'totalBersih',
        'persentase', 'periodeLabel',
    ));

})->name('laporan-kebersihan')->middleware('auth');

use App\Models\Santri;
use App\Models\KamarSantri;
use App\Models\Status;
use App\Models\Pelajar;

Route::get('/santri/laporan', function (\Illuminate\Http\Request $request) {

    $kamar = $request->query('kamar', '');
    $status = $request->query('status', '');
    $pelajar = $request->query('pelajar', '');

    $query = Santri::with(['kamarSantri', 'status', 'pelajar'])
        ->orderBy('kamar_santri_id')
        ->orderBy('nama');

    if ($kamar) {
        $query->where('kamar_santri_id', $kamar);
    }
    if ($status) {
        $query->where('status_id', $status);
    }
    if ($pelajar) {
        $query->where('pelajar_id', $pelajar);
    }

    $santris = $query->get();

    $unassigned = $santris->whereNull('kamar_santri_id');
    $assigned = $santris->whereNotNull('kamar_santri_id');

    $perKamar = $assigned->groupBy('kamar_santri_id');

    $kamarList = KamarSantri::orderBy('nama_kamar')->get();
    $statusList = Status::orderBy('nama')->get();
    $pelajarList = Pelajar::orderBy('nama')->get();

    $total = $santris->count();
    $totalAktif = $santris->where('aktif', true)->count();
    $jumlahKamar = $perKamar->count();
    $jumlahPendidikan = $santris->pluck('pelajar_id')->filter()->unique()->count();

    return view('laporan-santri', compact(
        'santris', 'perKamar', 'unassigned',
        'kamar', 'status', 'pelajar', 'kamarList', 'statusList', 'pelajarList',
        'total', 'totalAktif', 'jumlahKamar', 'jumlahPendidikan',
    ));

})->name('laporan-santri')->middleware('auth');

use App\Models\KategoriTamu;

Route::get('/laporan/masuk-keluar-tamu', function (\Illuminate\Http\Request $request) {

    $dari = $request->query('dari', now()->startOfMonth()->format('Y-m-d'));
    $sampai = $request->query('sampai', now()->format('Y-m-d'));
    $kategori = $request->query('kategori', '');
    $status = $request->query('status', '');

    $query = Tamu::with(['kategoriTamu', 'kamar'])
        ->whereBetween('tanggal_kunjungan', [$dari, $sampai]);

    if ($kategori) {
        $query->where('kategori_tamu_id', $kategori);
    }
    if ($status) {
        $query->where('status_kunjungan', $status);
    }

    $tamus = $query->orderBy('tanggal_kunjungan')->orderBy('jam_masuk')->get();

    $perTanggal = $tamus->groupBy(fn ($t) => $t->tanggal_kunjungan?->format('Y-m-d') ?? 'Tanpa Tanggal');

    $kategoriList = KategoriTamu::orderBy('nama')->get();

    $totalKunjungan = $tamus->count();
    $totalMasuk = $tamus->whereIn('status_kunjungan', ['Masuk', 'Menginap', 'Keluar', 'Selesai'])->count();
    $totalKeluar = $tamus->whereIn('status_kunjungan', ['Keluar', 'Selesai'])->count();
    $totalDalam = $tamus->whereIn('status_kunjungan', ['Menunggu', 'Masuk', 'Menginap'])->count();

    $statusOptions = ['Menunggu', 'Masuk', 'Menginap', 'Keluar', 'Selesai'];

    return view('laporan-masuk-keluar-tamu', compact(
        'tamus', 'perTanggal', 'dari', 'sampai', 'kategori', 'status',
        'kategoriList', 'statusOptions',
        'totalKunjungan', 'totalMasuk', 'totalKeluar', 'totalDalam',
    ));

})->name('laporan-masuk-keluar-tamu')->middleware('auth');

use App\Models\UkpKasKecil;
use App\Models\UkpUnit;

Route::get('/kesehatan/kas-kecil/laporan-lpj', function (\Illuminate\Http\Request $request) {

    $userUnitId = auth()->user()?->unit_ukp_id;

    $dari = Carbon::parse($request->query('dari', now()->startOfMonth()->format('Y-m-d')));
    $sampai = Carbon::parse($request->query('sampai', now()->format('Y-m-d')));

    $unit = $request->query('unit', $userUnitId ?? '');

    $saldoAwal = UkpKasKecil::query()
        ->whereNullableUnit($unit, $userUnitId)
        ->whereDate('tanggal', '<', $dari->toDateString())
        ->get()
        ->reduce(
            fn ($carry, $r) => $carry + ((float) $r->nominal * ($r->jenis === 'debit' ? 1 : -1)),
            0
        );

    $transactions = UkpKasKecil::query()
        ->with('unit')
        ->whereNullableUnit($unit, $userUnitId)
        ->whereBetween('tanggal', [$dari->toDateString(), $sampai->toDateString()])
        ->orderBy('tanggal')
        ->orderBy('id')
        ->get();

    $pemasukan = $transactions->where('jenis', 'debit')->values();
    $pengeluaran = $transactions->where('jenis', 'kredit')->values();

    $totalPemasukan = $pemasukan->sum(fn ($r) => (float) $r->nominal);
    $totalPengeluaran = $pengeluaran->sum(fn ($r) => (float) $r->nominal);
    $saldoAkhir = $saldoAwal + $totalPemasukan - $totalPengeluaran;

    $unitList = UkpUnit::orderBy('nama')->get();
    if ($userUnitId) {
        $unitList = $unitList->where('id', $userUnitId);
    }

    return view('laporan-kas-kecil', compact(
        'transactions', 'pemasukan', 'pengeluaran',
        'dari', 'sampai', 'unit', 'unitList',
        'saldoAwal', 'totalPemasukan', 'totalPengeluaran', 'saldoAkhir',
    ));

})->name('kas-kecil-lpj')->middleware('auth');

use App\Models\KegiatanSopir;
use App\Models\PemakaianKendaraan;
use App\Models\PencucianKendaraan;
use App\Models\Perbengkelan;
use App\Models\BjsKasKecil;
use App\Models\PertamananKegiatan;
use App\Models\PertamananHasil;
use App\Models\PertamananKasKecil;
use App\Models\PertamananLokasi;

Route::get('/bengkel-sopir/kas-kecil/laporan-lpj', function (\Illuminate\Http\Request $request) {

    $dari = Carbon::parse($request->query('dari', now()->startOfMonth()->format('Y-m-d')));
    $sampai = Carbon::parse($request->query('sampai', now()->format('Y-m-d')));

    $saldoAwal = BjsKasKecil::query()
        ->whereDate('tanggal', '<', $dari->toDateString())
        ->get()
        ->reduce(
            fn ($carry, $r) => $carry + ((float) $r->nominal * ($r->jenis === 'debit' ? 1 : -1)),
            0
        );

    $transactions = BjsKasKecil::query()
        ->whereBetween('tanggal', [$dari->toDateString(), $sampai->toDateString()])
        ->orderBy('tanggal')
        ->orderBy('id')
        ->get();

    $pemasukan = $transactions->where('jenis', 'debit')->values();
    $pengeluaran = $transactions->where('jenis', 'kredit')->values();

    $totalPemasukan = $pemasukan->sum(fn ($r) => (float) $r->nominal);
    $totalPengeluaran = $pengeluaran->sum(fn ($r) => (float) $r->nominal);
    $saldoAkhir = $saldoAwal + $totalPemasukan - $totalPengeluaran;

    return view('laporan-kas-kecil-bengkel', compact(
        'transactions', 'pemasukan', 'pengeluaran',
        'dari', 'sampai',
        'saldoAwal', 'totalPemasukan', 'totalPengeluaran', 'saldoAkhir',
    ));

})->name('bengkel-kas-kecil-lpj')->middleware('auth');

Route::get('/bengkel-sopir/laporan', function (\Illuminate\Http\Request $request) {

    $dari = $request->query('bulan')
        ? Carbon::createFromFormat('Y-m', $request->query('bulan'))->startOfMonth()
        : now()->startOfMonth();
    $sampai = (clone $dari)->endOfMonth();

    $perbaikan = Perbengkelan::query()
        ->with('kendaraan', 'jenisPerbaikan')
        ->whereBetween('tanggal', [$dari->toDateString(), $sampai->toDateString()])
        ->orderBy('tanggal')
        ->get();

    $kegiatan = KegiatanSopir::query()
        ->with('kendaraan', 'sopir')
        ->whereBetween('tanggal', [$dari->toDateString(), $sampai->toDateString()])
        ->orderBy('tanggal')
        ->get();

    $pemakaian = PemakaianKendaraan::query()
        ->with('kendaraan', 'peminjam', 'sopir')
        ->whereBetween('tanggal', [$dari->toDateString(), $sampai->toDateString()])
        ->orderBy('tanggal')
        ->get();

    $pencucian = PencucianKendaraan::query()
        ->with('kendaraan')
        ->whereBetween('tanggal', [$dari->toDateString(), $sampai->toDateString()])
        ->orderBy('tanggal')
        ->get();

    return view('bengkel-sopir-laporan', compact(
        'perbaikan', 'kegiatan', 'pemakaian', 'pencucian',
        'dari', 'sampai',
    ));

})->name('bengkel-sopir-laporan')->middleware('auth');

Route::get('/pertamanan/kas-kecil/laporan-lpj', function (\Illuminate\Http\Request $request) {

    $dari = Carbon::parse($request->query('dari', now()->startOfMonth()->format('Y-m-d')));
    $sampai = Carbon::parse($request->query('sampai', now()->format('Y-m-d')));

    $saldoAwal = PertamananKasKecil::query()
        ->whereDate('tanggal', '<', $dari->toDateString())
        ->get()
        ->reduce(
            fn ($carry, $r) => $carry + ((float) $r->nominal * ($r->jenis === PertamananKasKecil::JENIS_DEBIT ? 1 : -1)),
            0
        );

    $transactions = PertamananKasKecil::query()
        ->whereBetween('tanggal', [$dari->toDateString(), $sampai->toDateString()])
        ->orderBy('tanggal')
        ->orderBy('id')
        ->get();

    $pemasukan = $transactions->where('jenis', PertamananKasKecil::JENIS_DEBIT)->values();
    $pengeluaran = $transactions->where('jenis', PertamananKasKecil::JENIS_KREDIT)->values();

    $totalPemasukan = $pemasukan->sum(fn ($r) => (float) $r->nominal);
    $totalPengeluaran = $pengeluaran->sum(fn ($r) => (float) $r->nominal);
    $saldoAkhir = $saldoAwal + $totalPemasukan - $totalPengeluaran;

    return view('laporan-kas-kecil-pertamanan', compact(
        'transactions', 'pemasukan', 'pengeluaran',
        'dari', 'sampai',
        'saldoAwal', 'totalPemasukan', 'totalPengeluaran', 'saldoAkhir',
    ));

})->name('pertamanan-kas-kecil-lpj')->middleware('auth');

Route::get('/pertamanan/laporan', function (\Illuminate\Http\Request $request) {

    $dari = $request->query('bulan')
        ? Carbon::createFromFormat('Y-m', $request->query('bulan'))->startOfMonth()
        : now()->startOfMonth();
    $sampai = (clone $dari)->endOfMonth();

    $kegiatan = PertamananKegiatan::query()
        ->with('lokasi')
        ->whereBetween('tanggal', [$dari->toDateString(), $sampai->toDateString()])
        ->orderBy('tanggal')
        ->get();

    $hasil = PertamananHasil::query()
        ->with('lokasi')
        ->whereBetween('tanggal', [$dari->toDateString(), $sampai->toDateString()])
        ->orderBy('tanggal')
        ->get();

    $lokasiCount = PertamananLokasi::count();

    $kas = PertamananKasKecil::query()
        ->whereBetween('tanggal', [$dari->toDateString(), $sampai->toDateString()])
        ->get();

    $saldoAwal = PertamananKasKecil::query()
        ->whereDate('tanggal', '<', $dari->toDateString())
        ->get()
        ->reduce(
            fn ($carry, $r) => $carry + ((float) $r->nominal * ($r->jenis === PertamananKasKecil::JENIS_DEBIT ? 1 : -1)),
            0
        );

    $pemasukan = $kas->where('jenis', PertamananKasKecil::JENIS_DEBIT)->values();
    $pengeluaran = $kas->where('jenis', PertamananKasKecil::JENIS_KREDIT)->values();
    $totalPemasukan = $pemasukan->sum(fn ($r) => (float) $r->nominal);
    $totalPengeluaran = $pengeluaran->sum(fn ($r) => (float) $r->nominal);
    $saldoAkhir = $saldoAwal + $totalPemasukan - $totalPengeluaran;

    return view('laporan-pertamanan', compact(
        'kegiatan', 'hasil', 'lokasiCount',
        'dari', 'sampai',
        'saldoAwal', 'pemasukan', 'pengeluaran',
        'totalPemasukan', 'totalPengeluaran', 'saldoAkhir',
    ));

})->name('pertamanan-laporan')->middleware('auth');

Route::get('/admin/laporan-kamar-terisi/export', LaporanKamarTerisiExportController::class)
    ->name('laporan-kamar-terisi.export')
    ->middleware('auth');

/*
|--------------------------------------------------------------------------
| PORTAL WALI SANTRI (WEB)
|--------------------------------------------------------------------------
*/

Route::prefix('portal')->name('portal.')->group(function () {

    Route::get('/login', [PortalController::class, 'formLogin'])->name('login');
    Route::post('/login', [PortalController::class, 'login'])->name('login.post');

    Route::middleware('auth')->group(function () {
        Route::get('/', [PortalController::class, 'index'])->name('index');
        Route::get('/anak/{santri}', [PortalController::class, 'anak'])
            ->whereNumber('santri')
            ->name('anak');
        Route::post('/anak/{santri}/izin', [PortalController::class, 'ajukanIzin'])
            ->whereNumber('santri')
            ->name('izin.post');
        Route::post('/notifikasi/{notifikasi}/baca', [PortalController::class, 'bacaNotifikasi'])
            ->whereNumber('notifikasi')
            ->name('notifikasi.baca');
        Route::post('/logout', [PortalController::class, 'logout'])->name('logout');
    });
});