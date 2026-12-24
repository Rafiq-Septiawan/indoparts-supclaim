<?php

namespace App\Exports;

use App\Models\Division;
use App\Models\ErrorReport;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RingkasanSheet implements FromArray, WithTitle, ShouldAutoSize, WithEvents
{
    private const TOP_SUPPLIER = 15;

    private string $dari;
    private string $sampai;

    /** @var array<int, int> */
    private array $sectionHeaderRows = [];

    /** @var array<int, int> */
    private array $tableHeaderRows = [];

    /** @var array<int, array{start: int, end: int}> */
    private array $tableDataRanges = [];

    /** @var array<int, int> */
    private array $totalRows = [];

    public function __construct(
        string $dari,
        string $sampai,
        private ?int $divisionId = null,
    ) {
        $this->dari = Carbon::parse($dari)->toDateString();
        $this->sampai = Carbon::parse($sampai)->toDateString();
    }

    public function title(): string
    {
        return 'Ringkasan';
    }

    public function array(): array
    {
        $reports = ErrorReport::query()
            ->with(['division', 'supplier'])
            ->withCount('photos')
            ->whereBetween('report_date', [$this->dari, $this->sampai])
            ->when($this->divisionId, fn ($q) => $q->where('division_id', $this->divisionId))
            ->get();

        $cakupan = $this->divisionId
            ? 'Divisi ' . (Division::find($this->divisionId)?->name ?? '-')
            : 'Semua Divisi';

        $totalLaporan = $reports->count();
        $totalKoli = (int) $reports->where('unit', 'koli')->sum('quantity');
        $totalPcs = (int) $reports->where('unit', 'pcs')->sum('quantity');
        $totalImpor = $reports->filter(fn ($r) => $r->supplierDisplayType() === 'impor')->count();
        $totalLokal = $reports->filter(fn ($r) => $r->supplierDisplayType() === 'lokal')->count();
        $denganFoto = $reports->filter(fn ($r) => ($r->photos_count ?? 0) > 0)->count();
        $tanpaFoto = $totalLaporan - $denganFoto;

        $rows = [];

        // Banner (Row 1 - 2)
        $rows[] = ['LAPORAN REKAP KESALAHAN BARANG SUPPLIER', '', '', '', '', ''];
        $rows[] = ['Ringkasan Eksekutif & Statistik Klaim Supplier', '', '', '', '', ''];
        $rows[] = [''];

        // Informasi Laporan (Row 4 - 7)
        $rows[] = ['Periode Laporan', Carbon::parse($this->dari)->format('d/m/Y') . ' s/d ' . Carbon::parse($this->sampai)->format('d/m/Y'), '', 'Tanggal Cetak', now()->format('d/m/Y H:i'), ''];
        $rows[] = ['Cakupan Divisi', $cakupan, '', 'Dicetak Oleh', Auth::user()?->name ?? 'Sistem', ''];
        $rows[] = [''];

        // Bagian 1: Ringkasan Statistik Utama
        $this->sectionHeaderRows[] = count($rows) + 1;
        $rows[] = ['1. RINGKASAN STATISTIK UTAMA', '', '', '', '', ''];

        $this->tableHeaderRows[] = count($rows) + 1;
        $rows[] = ['Indikator', 'Nilai', 'Satuan / Keterangan', '', '', ''];

        $kpiStart = count($rows) + 1;
        $rows[] = ['Total Laporan Masuk', $totalLaporan, 'Laporan', '', '', ''];
        $rows[] = ['Total Barang Bermasalah (Koli)', $totalKoli, 'Koli', '', '', ''];
        $rows[] = ['Total Barang Bermasalah (Pcs)', $totalPcs, 'Pcs', '', '', ''];
        $rows[] = ['Laporan Supplier Impor', $totalImpor, 'Laporan (' . ($totalLaporan > 0 ? round(($totalImpor / $totalLaporan) * 100, 1) : 0) . '%)', '', '', ''];
        $rows[] = ['Laporan Supplier Lokal', $totalLokal, 'Laporan (' . ($totalLaporan > 0 ? round(($totalLokal / $totalLaporan) * 100, 1) : 0) . '%)', '', '', ''];
        $rows[] = ['Laporan Dengan Foto Bukti', $denganFoto, 'Laporan (' . $tanpaFoto . ' tanpa foto)', '', '', ''];
        $this->tableDataRanges[] = ['start' => $kpiStart, 'end' => count($rows)];

        $rows[] = [''];

        // Bagian 2: Rekap Per Divisi
        $this->sectionHeaderRows[] = count($rows) + 1;
        $rows[] = ['2. REKAP BERDASARKAN DIVISI PELAPOR', '', '', '', '', ''];

        $this->tableHeaderRows[] = count($rows) + 1;
        $rows[] = ['No', 'Divisi', 'Jumlah Laporan', 'Total Koli', 'Total Pcs', 'Persentase'];

        $byDivision = $reports
            ->groupBy('division_id')
            ->map(function ($group) use ($totalLaporan) {
                $first = $group->first();
                $count = $group->count();

                return [
                    'name' => $first->division?->name ?? '-',
                    'count' => $count,
                    'koli' => (int) $group->where('unit', 'koli')->sum('quantity'),
                    'pcs' => (int) $group->where('unit', 'pcs')->sum('quantity'),
                    'pct' => $totalLaporan > 0 ? round(($count / $totalLaporan) * 100, 1) . '%' : '0%',
                ];
            })
            ->sortByDesc('count')
            ->values();

        $divStart = count($rows) + 1;
        if ($byDivision->isEmpty()) {
            $rows[] = ['-', 'Belum ada data pada periode ini', 0, 0, 0, '0%'];
        } else {
            foreach ($byDivision as $idx => $div) {
                $rows[] = [$idx + 1, $div['name'], $div['count'], $div['koli'], $div['pcs'], $div['pct']];
            }
        }
        $this->tableDataRanges[] = ['start' => $divStart, 'end' => count($rows)];

        $this->totalRows[] = count($rows) + 1;
        $rows[] = ['', 'TOTAL', $totalLaporan, $totalKoli, $totalPcs, $totalLaporan > 0 ? '100%' : '0%'];

        $rows[] = [''];

        // Bagian 3: Rekap Supplier Terbanyak
        $this->sectionHeaderRows[] = count($rows) + 1;
        $rows[] = ['3. DAFTAR SUPPLIER BERMASALAH (TOP ' . self::TOP_SUPPLIER . ')', '', '', '', '', ''];

        $this->tableHeaderRows[] = count($rows) + 1;
        $rows[] = ['No', 'Nama Supplier', 'Tipe', 'Jumlah Laporan', 'Total Koli', 'Total Pcs'];

        $topSuppliers = $reports
            ->groupBy(fn ($r) => $r->supplier_id
                ? 'id:' . $r->supplier_id
                : 'custom:' . mb_strtolower($r->custom_supplier_name ?? '') . '|' . ($r->custom_supplier_type ?? ''))
            ->map(function ($group) {
                $first = $group->first();

                return [
                    'name' => $first->supplierDisplayName(),
                    'type' => ucfirst($first->supplierDisplayType()),
                    'total' => $group->count(),
                    'koli' => (int) $group->where('unit', 'koli')->sum('quantity'),
                    'pcs' => (int) $group->where('unit', 'pcs')->sum('quantity'),
                ];
            })
            ->sortBy([
                ['total', 'desc'],
                ['name', 'asc'],
            ])
            ->take(self::TOP_SUPPLIER)
            ->values();

        $supStart = count($rows) + 1;
        if ($topSuppliers->isEmpty()) {
            $rows[] = ['-', 'Belum ada laporan pada periode ini', '-', 0, 0, 0];
        } else {
            foreach ($topSuppliers as $idx => $item) {
                $rows[] = [
                    $idx + 1,
                    $item['name'],
                    $item['type'],
                    $item['total'],
                    $item['koli'],
                    $item['pcs'],
                ];
            }
        }
        $this->tableDataRanges[] = ['start' => $supStart, 'end' => count($rows)];

        $this->totalRows[] = count($rows) + 1;
        $rows[] = [
            '',
            'TOTAL (TOP ' . $topSuppliers->count() . ' SUPPLIER)',
            '',
            (int) $topSuppliers->sum('total'),
            (int) $topSuppliers->sum('koli'),
            (int) $topSuppliers->sum('pcs'),
        ];

        return $rows;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $this->applyStyles($sheet);
            },
        ];
    }

    private function applyStyles(Worksheet $sheet): void
    {
        // Banner
        $sheet->mergeCells('A1:F1');
        $sheet->mergeCells('A2:F2');
        $sheet->getRowDimension(1)->setRowHeight(28);
        $sheet->getRowDimension(2)->setRowHeight(20);

        $sheet->getStyle('A1:F1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 14, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1E3A5F']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);

        $sheet->getStyle('A2:F2')->applyFromArray([
            'font' => ['italic' => true, 'size' => 10, 'color' => ['rgb' => '334155']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'E2E8F0']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);

        // Info metadata box (rows 4-5)
        $sheet->mergeCells('B4:C4');
        $sheet->mergeCells('E4:F4');
        $sheet->mergeCells('B5:C5');
        $sheet->mergeCells('E5:F5');

        $sheet->getStyle('A4:F5')->applyFromArray([
            'font' => ['size' => 10],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F8FAFC']],
            'borders' => [
                'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']],
            ],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getStyle('A4:A5')->getFont()->setBold(true);
        $sheet->getStyle('D4:D5')->getFont()->setBold(true);
        $sheet->getRowDimension(4)->setRowHeight(20);
        $sheet->getRowDimension(5)->setRowHeight(20);

        // Section headers
        foreach ($this->sectionHeaderRows as $row) {
            $sheet->mergeCells("A{$row}:F{$row}");
            $sheet->getRowDimension($row)->setRowHeight(22);
            $sheet->getStyle("A{$row}:F{$row}")->applyFromArray([
                'font' => ['bold' => true, 'size' => 11, 'color' => ['rgb' => '1E3A5F']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'DBEAFE']],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            ]);
        }

        // Table headers
        foreach ($this->tableHeaderRows as $idx => $row) {
            $sheet->getRowDimension($row)->setRowHeight(22);
            if ($idx === 0) {
                $sheet->mergeCells("C{$row}:F{$row}");
            }
            $sheet->getStyle("A{$row}:F{$row}")->applyFromArray([
                'font' => ['bold' => true, 'size' => 10, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '334155']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                'borders' => [
                    'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '475569']],
                ],
            ]);
        }

        // Data rows
        foreach ($this->tableDataRanges as $idx => $range) {
            for ($r = $range['start']; $r <= $range['end']; $r++) {
                $sheet->getRowDimension($r)->setRowHeight(19);
                if ($idx === 0) {
                    $sheet->mergeCells("C{$r}:F{$r}");
                    $sheet->getStyle("B{$r}")->getNumberFormat()->setFormatCode('#,##0');
                    $sheet->getStyle("B{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                } else {
                    $sheet->getStyle("A{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle("C{$r}")->getAlignment()->setHorizontal($idx === 1 ? Alignment::HORIZONTAL_RIGHT : Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle("D{$r}:E{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                    $sheet->getStyle("F{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                    $sheet->getStyle("C{$r}:E{$r}")->getNumberFormat()->setFormatCode('#,##0');
                    if ($idx === 1) {
                        $sheet->getStyle("C{$r}:E{$r}")->getNumberFormat()->setFormatCode('#,##0');
                    } else {
                        $sheet->getStyle("D{$r}:F{$r}")->getNumberFormat()->setFormatCode('#,##0');
                    }
                }

                $bg = ($r - $range['start']) % 2 === 1 ? 'F8FAFC' : 'FFFFFF';
                $sheet->getStyle("A{$r}:F{$r}")->applyFromArray([
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $bg]],
                    'borders' => [
                        'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']],
                    ],
                    'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
                ]);
            }
        }

        // Total rows
        foreach ($this->totalRows as $row) {
            $sheet->getRowDimension($row)->setRowHeight(21);
            $sheet->getStyle("A{$row}:F{$row}")->applyFromArray([
                'font' => ['bold' => true, 'size' => 10, 'color' => ['rgb' => '0F172A']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'E2E8F0']],
                'borders' => [
                    'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '94A3B8']],
                ],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            ]);
            $sheet->getStyle("C{$row}:F{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle("C{$row}:E{$row}")->getNumberFormat()->setFormatCode('#,##0');
        }

        // Minimum comfortable column widths
        $minWidths = ['A' => 18, 'B' => 30, 'C' => 16, 'D' => 16, 'E' => 16, 'F' => 16];
        foreach ($minWidths as $col => $width) {
            $current = $sheet->getColumnDimension($col)->getWidth();
            if ($current < $width) {
                $sheet->getColumnDimension($col)->setAutoSize(false);
                $sheet->getColumnDimension($col)->setWidth($width);
            }
        }
    }
}
