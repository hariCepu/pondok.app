<?php

namespace App\Support;

use App\Models\Kamar;
use App\Models\KamarTransaksi;
use App\Models\KategoriTamu;
use App\Models\TipeKamar;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use OpenSpout\Common\Entity\Cell;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Style\Border;
use OpenSpout\Common\Entity\Style\BorderPart;
use OpenSpout\Common\Entity\Style\CellAlignment;
use OpenSpout\Common\Entity\Style\CellVerticalAlignment;
use OpenSpout\Common\Entity\Style\Color;
use OpenSpout\Common\Entity\Style\Style;
use OpenSpout\Writer\XLSX\Options;
use OpenSpout\Writer\XLSX\Writer;

final class LaporanKamarTerisiService
{
    public const FILTER_KEYS = [
        'tanggal_checkin_dari',
        'tanggal_checkin_sampai',
        'kategori_tamu_id',
        'jenis_kamar_id',
        'tipe_kamar_id',
        'search',
    ];

    public const HEADERS = [
        'No',
        'Nomor/Nama Kamar',
        'Jenis Kamar',
        'Tipe Kamar',
        'Nama Tamu',
        'Kategori Tamu',
        'Jumlah Penghuni',
        'Tanggal Check-In',
        'Rencana Check-Out',
        'Lama Menginap',
        'Petugas Check-In',
        'Keterangan',
    ];

    public static function filtersFromRequest(Request $request): array
    {
        return self::normalizeFilters($request->only(self::FILTER_KEYS));
    }

    public static function normalizeFilters(array $input): array
    {
        $date = static function ($value): string {
            $value = trim((string) $value);

            if ($value === '') {
                return '';
            }

            $date = \DateTimeImmutable::createFromFormat('!Y-m-d', $value);

            return ($date && $date->format('Y-m-d') === $value) ? $value : '';
        };

        $id = static function ($value): ?int {
            $value = trim((string) $value);

            return (ctype_digit($value) && (int) $value > 0) ? (int) $value : null;
        };

        return [
            'tanggal_checkin_dari' => $date($input['tanggal_checkin_dari'] ?? ''),
            'tanggal_checkin_sampai' => $date($input['tanggal_checkin_sampai'] ?? ''),
            'kategori_tamu_id' => $id($input['kategori_tamu_id'] ?? null),
            'jenis_kamar_id' => $id($input['jenis_kamar_id'] ?? null),
            'tipe_kamar_id' => $id($input['tipe_kamar_id'] ?? null),
            'search' => trim((string) ($input['search'] ?? '')),
        ];
    }

    public static function queryParameters(array $filters): array
    {
        return array_filter(
            self::normalizeFilters($filters),
            static fn ($value): bool => $value !== null && $value !== ''
        );
    }

    public static function query(array $filters): Builder
    {
        $filters = self::normalizeFilters($filters);

        $query = KamarTransaksi::query()
            ->with([
                'kamar.tipeKamar',
                'tamu',
                'tamuRombongan',
                'kategoriTamu',
                'tipeKamar',
                'petugasCheckin',
            ])
            ->where('status', KamarTransaksi::STATUS_AKTIF);

        if ($filters['tanggal_checkin_dari'] !== '') {
            $query->whereDate('tanggal_checkin', '>=', $filters['tanggal_checkin_dari']);
        }

        if ($filters['tanggal_checkin_sampai'] !== '') {
            $query->whereDate('tanggal_checkin', '<=', $filters['tanggal_checkin_sampai']);
        }

        if ($filters['kategori_tamu_id']) {
            $query->where('kategori_tamu_id', $filters['kategori_tamu_id']);
        }

        if ($filters['jenis_kamar_id']) {
            $query->where('kamar_id', $filters['jenis_kamar_id']);
        }

        if ($filters['tipe_kamar_id']) {
            $query->where('tipe_kamar_id', $filters['tipe_kamar_id']);
        }

        if ($filters['search'] !== '') {
            $like = '%'.$filters['search'].'%';

            $query->where(function (Builder $searchQuery) use ($like): void {
                $searchQuery
                    ->where('nama_tamu', 'like', $like)
                    ->orWhere('nama_kamar', 'like', $like)
                    ->orWhereHas('tamu', fn (Builder $q) => $q->where('nama_tamu', 'like', $like))
                    ->orWhereHas('tamuRombongan', fn (Builder $q) => $q->where('nama_rombongan', 'like', $like))
                    ->orWhereHas('kamar', fn (Builder $q) => $q->where('nama_kamar', 'like', $like));
            });
        }

        return $query->orderBy('nama_kamar')->orderBy('id');
    }

    public static function options(): array
    {
        return [
            'kategoriTamuList' => KategoriTamu::query()->orderBy('nama')->get(),
            'tipeKamarList' => TipeKamar::query()->orderBy('nama')->get(),
            'kamarList' => Kamar::query()->orderBy('nama_kamar')->get(['id', 'nama_kamar']),
        ];
    }

    public static function getReport(array $filters = []): array
    {
        $filters = self::normalizeFilters($filters);
        $transaksi = self::query($filters)->get();
        $options = self::options();

        $rows = $transaksi
            ->map(fn (KamarTransaksi $item): array => self::mapRow($item))
            ->sortBy(fn (array $row): string => mb_strtolower($row['nomor_kamar'].'|'.$row['nama_tamu']))
            ->values()
            ->map(function (array $row, int $index): array {
                $row['no'] = $index + 1;

                return $row;
            });

        $kategori = $rows
            ->groupBy('kategori_tamu')
            ->map(fn (Collection $group, string $nama): array => [
                'nama' => $nama,
                'jumlah_kamar' => $group->count(),
                'jumlah_penghuni' => (int) $group->sum('jumlah_penghuni'),
            ])
            ->sortBy('nama')
            ->values();

        $filterParts = self::filterParts($filters, $options);

        return [
            'filters' => $filters,
            'rows' => $rows,
            'summary' => [
                'totalKamarTerisi' => $rows->count(),
                'totalPenghuni' => (int) $rows->sum('jumlah_penghuni'),
                'kategori' => $kategori,
            ],
            'options' => $options,
            'filterParts' => $filterParts,
            'filterText' => $filterParts
                ? implode(' | ', array_map(
                    fn (string $label, string $value): string => $label.': '.$value,
                    array_keys($filterParts),
                    array_values($filterParts)
                ))
                : 'Semua Data',
        ];
    }

    protected static function mapRow(KamarTransaksi $transaksi): array
    {
        $jenisTamu = ($transaksi->jenis_tamu === 'rombongan' || $transaksi->tamu_rombongan_id)
            ? 'rombongan'
            : 'pribadi';

        if ($jenisTamu === 'rombongan') {
            $namaTamu = $transaksi->tamuRombongan?->nama_rombongan ?: $transaksi->nama_tamu;
            $jumlahPenghuni = (int) ($transaksi->tamuRombongan?->jumlah_tamu ?? $transaksi->jumlah_penghuni ?? 0);
        } else {
            $namaTamu = $transaksi->tamu?->nama_tamu ?: $transaksi->nama_tamu;
            $jumlahPenghuni = (int) ($transaksi->jumlah_penghuni ?? 1);
        }

        $lamaMenginap = $transaksi->lama_menginap;

        if ($lamaMenginap === null && $transaksi->tanggal_checkin && $transaksi->tanggal_rencana_checkout) {
            $lamaMenginap = max(0, (int) Carbon::parse($transaksi->tanggal_checkin)->diffInDays(Carbon::parse($transaksi->tanggal_rencana_checkout)));
        }

        return [
            'no' => 0,
            'nomor_kamar' => $transaksi->nama_kamar ?: $transaksi->kamar?->nama_kamar ?: '-',
            'jenis_kamar' => $transaksi->kamar?->nama_kamar ?: $transaksi->nama_kamar ?: '-',
            'tipe_kamar' => $transaksi->tipeKamar?->nama ?? $transaksi->kamar?->tipeKamar?->nama ?? '-',
            'nama_tamu' => $namaTamu ?: '-',
            'kategori_tamu' => $transaksi->kategoriTamu?->nama ?: '-',
            'jumlah_penghuni' => $jumlahPenghuni,
            'tanggal_checkin' => $transaksi->tanggal_checkin?->format('d-m-Y') ?? '-',
            'tanggal_rencana_checkout' => $transaksi->tanggal_rencana_checkout?->format('d-m-Y') ?? '-',
            'lama_menginap' => (int) ($lamaMenginap ?? 0),
            'petugas_checkin' => $transaksi->petugasCheckin?->name ?: '-',
            'keterangan' => filled($transaksi->keterangan) ? $transaksi->keterangan : '-',
            'jenis_tamu' => $jenisTamu,
        ];
    }

    protected static function filterParts(array $filters, array $options): array
    {
        $parts = [];

        $dari = $filters['tanggal_checkin_dari'];
        $sampai = $filters['tanggal_checkin_sampai'];

        if ($dari !== '' || $sampai !== '') {
            $parts['Tanggal Check-In'] = match (true) {
                $dari !== '' && $sampai !== '' => $dari.' s.d. '.$sampai,
                $dari !== '' => 'Mulai '.$dari,
                default => 'Sampai '.$sampai,
            };
        }

        if ($filters['kategori_tamu_id']) {
            $nama = $options['kategoriTamuList']->firstWhere('id', $filters['kategori_tamu_id'])?->nama;
            $parts['Kategori Tamu'] = $nama ?: (string) $filters['kategori_tamu_id'];
        }

        if ($filters['jenis_kamar_id']) {
            $nama = $options['kamarList']->firstWhere('id', $filters['jenis_kamar_id'])?->nama_kamar;
            $parts['Jenis Kamar'] = $nama ?: (string) $filters['jenis_kamar_id'];
        }

        if ($filters['tipe_kamar_id']) {
            $nama = $options['tipeKamarList']->firstWhere('id', $filters['tipe_kamar_id'])?->nama;
            $parts['Tipe Kamar'] = $nama ?: (string) $filters['tipe_kamar_id'];
        }

        if ($filters['search'] !== '') {
            $parts['Pencarian'] = $filters['search'];
        }

        return $parts;
    }

    public static function downloadFilename(): string
    {
        return 'laporan-kamar-terisi-'.now()->format('Y-m-d').'.xlsx';
    }

    public static function exportXlsx(array $report, string $path): void
    {
        $rows = $report['rows'];
        $summary = $report['summary'];
        $filterText = $report['filterText'];
        $tanggalCetak = now()->format('d-m-Y');

        $border = new Border(
            new BorderPart(Border::LEFT, 'B7C9BE', Border::WIDTH_THIN),
            new BorderPart(Border::RIGHT, 'B7C9BE', Border::WIDTH_THIN),
            new BorderPart(Border::TOP, 'B7C9BE', Border::WIDTH_THIN),
            new BorderPart(Border::BOTTOM, 'B7C9BE', Border::WIDTH_THIN),
        );

        $titleStyle = (new Style)
            ->setFontName('Calibri')
            ->setFontSize(14)
            ->setFontBold()
            ->setCellAlignment(CellAlignment::CENTER)
            ->setCellVerticalAlignment(CellVerticalAlignment::CENTER);

        $metaStyle = (new Style)
            ->setFontName('Calibri')
            ->setFontSize(10)
            ->setFontItalic()
            ->setFontColor('475569');

        $summaryStyle = (new Style)
            ->setFontName('Calibri')
            ->setFontSize(10)
            ->setFontBold()
            ->setFontColor('14532D');

        $headerStyle = (new Style)
            ->setFontName('Calibri')
            ->setFontSize(9)
            ->setFontBold()
            ->setFontColor(Color::WHITE)
            ->setBackgroundColor('166534')
            ->setBorder($border)
            ->setCellAlignment(CellAlignment::CENTER)
            ->setCellVerticalAlignment(CellVerticalAlignment::CENTER)
            ->setShouldWrapText();

        $textStyle = (new Style)
            ->setFontName('Calibri')
            ->setFontSize(9)
            ->setBorder($border)
            ->setCellVerticalAlignment(CellVerticalAlignment::TOP)
            ->setShouldWrapText();

        $centerStyle = (new Style)
            ->setFontName('Calibri')
            ->setFontSize(9)
            ->setBorder($border)
            ->setCellAlignment(CellAlignment::CENTER)
            ->setCellVerticalAlignment(CellVerticalAlignment::TOP)
            ->setShouldWrapText();

        $sectionStyle = (new Style)
            ->setFontName('Calibri')
            ->setFontSize(10)
            ->setFontBold()
            ->setFontColor('14532D');

        $columnStyles = [
            $centerStyle,
            $textStyle,
            $textStyle,
            $textStyle,
            $textStyle,
            $textStyle,
            $centerStyle,
            $centerStyle,
            $centerStyle,
            $centerStyle,
            $textStyle,
            $textStyle,
        ];

        $widths = [];

        foreach (self::HEADERS as $index => $header) {
            $widths[$index + 1] = mb_strlen($header);
        }

        foreach ($rows as $row) {
            $values = self::rowValues($row);

            foreach ($values as $index => $value) {
                $widths[$index + 1] = max($widths[$index + 1], mb_strlen((string) $value));
            }
        }

        $options = new Options;

        foreach ($widths as $columnIndex => $length) {
            $options->setColumnWidth(min(max($length + 2, 8), 44), $columnIndex);
        }

        $columnCount = count(self::HEADERS);

        $options->mergeCells(0, 1, $columnCount - 1, 1);
        $options->mergeCells(0, 2, $columnCount - 1, 2);
        $options->mergeCells(0, 3, $columnCount - 1, 3);
        $options->mergeCells(0, 4, $columnCount - 1, 4);

        $dataStartRow = 7;
        $nextRow = $dataStartRow;

        if ($rows->isEmpty()) {
            $options->mergeCells(0, $nextRow, $columnCount - 1, $nextRow);
            $nextRow++;
        } else {
            $nextRow += $rows->count();
        }

        $nextRow++;

        if ($rows->isNotEmpty()) {
            $options->mergeCells(0, $nextRow, $columnCount - 1, $nextRow);
        }

        $writer = new Writer($options);
        $writer->openToFile($path);

        $writer->addRow(self::mergedRow('LAPORAN KAMAR TERISI TAMU', $columnCount, $titleStyle));
        $writer->addRow(self::mergedRow('Tanggal Cetak: '.$tanggalCetak, $columnCount, $metaStyle));
        $writer->addRow(self::mergedRow(
            'Total Kamar Terisi: '.$summary['totalKamarTerisi'].' | Total Jumlah Penghuni: '.$summary['totalPenghuni'],
            $columnCount,
            $summaryStyle
        ));
        $writer->addRow(self::mergedRow('Filter: '.$filterText, $columnCount, $metaStyle));
        $writer->addRow(new Row([]));
        $writer->addRow(Row::fromValues(self::HEADERS, $headerStyle));

        if ($rows->isEmpty()) {
            $writer->addRow(self::mergedRow('Tidak ada kamar yang sedang terisi sesuai filter.', $columnCount, $metaStyle));
        } else {
            foreach ($rows as $row) {
                $cells = [];

                foreach (self::rowValues($row) as $index => $value) {
                    $cells[] = Cell::fromValue($value, $columnStyles[$index] ?? $textStyle);
                }

                $writer->addRow(new Row($cells));
            }
        }

        if ($rows->isNotEmpty()) {
            $writer->addRow(new Row([]));
            $writer->addRow(self::mergedRow('RINGKASAN KATEGORI TAMU', $columnCount, $sectionStyle));
            $writer->addRow(Row::fromValuesWithStyles(
                ['Kategori Tamu', 'Jumlah Kamar', 'Jumlah Penghuni'],
                null,
                [$headerStyle, $headerStyle, $headerStyle]
            ));

            foreach ($summary['kategori'] as $kategori) {
                $writer->addRow(new Row([
                    Cell::fromValue($kategori['nama'], $textStyle),
                    Cell::fromValue($kategori['jumlah_kamar'], $centerStyle),
                    Cell::fromValue($kategori['jumlah_penghuni'], $centerStyle),
                ]));
            }
        }

        $writer->close();
    }

    protected static function rowValues(array $row): array
    {
        return [
            $row['no'],
            $row['nomor_kamar'],
            $row['jenis_kamar'],
            $row['tipe_kamar'],
            $row['nama_tamu'],
            $row['kategori_tamu'],
            $row['jumlah_penghuni'],
            $row['tanggal_checkin'],
            $row['tanggal_rencana_checkout'],
            $row['lama_menginap'],
            $row['petugas_checkin'],
            $row['keterangan'],
        ];
    }

    protected static function mergedRow(string $value, int $columnCount, Style $style): Row
    {
        return Row::fromValues(
            array_merge([$value], array_fill(0, $columnCount - 1, null)),
            $style
        );
    }
}
