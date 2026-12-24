<?php

namespace App\Exports;

use App\Models\Division;
use App\Models\ErrorReport;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ErrorReportsExport implements FromArray, WithTitle, ShouldAutoSize, WithEvents
{
    private Carbon $dari;
    private Carbon $sampai;

    private int $detailEndRow = 4;
    private int $detailTotalRow = 4;
    private int $summaryEndRow = 4;
    private int $divEndRow = 4;
    private int $divTotalRow = 4;
    private int $supEndRow = 4;
    private int $supTotalRow = 4;

    public function __construct(
        string $dari,
        string $sampai,
        private ?int $divisionId = null,
    ) {
        $this->dari = Carbon::parse($dari)->startOfDay();
        $this->sampai = Carbon::parse($sampai)->endOfDay();
    }

    public function title(): string
    {
        return 'Rekap Laporan';
    }

    public function array(): array
    {
        $reports = ErrorReport::query()
            ->with(['user', 'division', 'supplier'])
            ->withCount('photos')
            ->whereBetween('report_date', [
                $this->dari->toDateString(),
                $this->sampai->toDateString(),
            ])
            ->when($this->divisionId, fn ($q) => $q->where('division_id', $this->divisionId))
            ->orderByDesc('report_date')
            ->orderByDesc('id')
            ->get();

        $cakupan = $this->divisionId
            ? 'Divisi ' . (Division::find($this->divisionId)?->name ?? '-')
            : 'Semua Divisi';

        $totalLaporan = $reports->count();
        $totalKoli = (int) $reports->where('unit', 'koli')->sum('quantity');
        $totalPcs = (int) $reports->where('unit', 'pcs')->sum('quantity');
        $totalImpor = $reports->filter(fn ($r) => $r->supplierDisplayType() === 'impor')->count();
        $totalLokal = $reports->filter(fn ($r) => $r->supplierDisplayType() === 'lokal')->count();
        $totalFoto = (int) $reports->sum('photos_count');

        // Data tabel detail (kolom A-N)
        $detailRows = [];
        if ($reports->isEmpty()) {
            $detailRows[] = ['-', '-', '-', '-', 'Belum ada data', '-', '-', '-', '-', '-', 0, '-', '-', 0];
        } else {
            foreach ($reports as $index => $report) {
                $detailRows[] = [
                    $index + 1,
                    $report->report_date?->format('d/m/Y') ?? '-',
                    $report->created_at?->format('d/m/Y H:i') ?? '-',
                    $report->user?->employee_id ?? '-',
                    $report->user?->name ?? '-',
                    $report->division?->name ?? '-',
                    $report->supplierDisplayName(),
                    ucfirst($report->supplierDisplayType()),
                    $report->container_number ?: '-',
                    $report->item_name ?: '-',
                    (int) $report->quantity,
                    ucfirst((string) $report->unit),
                    $report->notes ?: '-',
                    (int) ($report->photos_count ?? 0),
                ];
            }
        }
        $detailTotalRowData = [
            '', 'TOTAL', $totalLaporan . ' Laporan', '', '', '', '', '', '',
            'Koli: ' . number_format($totalKoli) . ', Pcs: ' . number_format($totalPcs),
            (int) $reports->sum('quantity'), '', '', $totalFoto,
        ];

        // Data ringkasan (kolom P-R)
        $summaryRows = [
            ['Total Laporan', $totalLaporan, 'Laporan'],
            ['Total Koli', $totalKoli, 'Koli'],
            ['Total Pcs', $totalPcs, 'Pcs'],
            ['Supplier Impor', $totalImpor, 'Laporan'],
            ['Supplier Lokal', $totalLokal, 'Laporan'],
            ['Total Foto Bukti', $totalFoto, 'Foto'],
        ];

        // Data rekap divisi (kolom T-X)
        $divRows = $reports
            ->groupBy('division_id')
            ->map(function ($group) use ($totalLaporan) {
                $count = $group->count();

                return [
                    $group->first()->division?->name ?? '-',
                    $count,
                    (int) $group->where('unit', 'koli')->sum('quantity'),
                    (int) $group->where('unit', 'pcs')->sum('quantity'),
                    $totalLaporan > 0 ? round(($count / $totalLaporan) * 100, 1) . '%' : '0%',
                ];
            })
            ->sortByDesc(fn ($row) => $row[1])
            ->values()
            ->all();

        if (empty($divRows)) {
            $divRows[] = ['-', 0, 0, 0, '0%'];
        }
        $divTotalData = ['TOTAL', $totalLaporan, $totalKoli, $totalPcs, $totalLaporan > 0 ? '100%' : '0%'];

        // Data rekap supplier (kolom Z-AE)
        $supRows = $reports
            ->groupBy(fn ($r) => $r->supplier_id
                ? 'id:' . $r->supplier_id
                : 'custom:' . mb_strtolower($r->custom_supplier_name ?? '') . '|' . ($r->custom_supplier_type ?? ''))
            ->map(function ($group) use ($totalLaporan) {
                $first = $group->first();
                $count = $group->count();

                return [
                    $first->supplierDisplayName(),
                    ucfirst($first->supplierDisplayType()),
                    $count,
                    (int) $group->where('unit', 'koli')->sum('quantity'),
                    (int) $group->where('unit', 'pcs')->sum('quantity'),
                    $totalLaporan > 0 ? round(($count / $totalLaporan) * 100, 1) . '%' : '0%',
                ];
            })
            ->sortBy([
                [2, 'desc'],
                [0, 'asc'],
            ])
            ->values()
            ->all();

        if (empty($supRows)) {
            $supRows[] = ['-', '-', 0, 0, 0, '0%'];
        }
        $supTotalData = ['TOTAL', '', $totalLaporan, $totalKoli, $totalPcs, $totalLaporan > 0 ? '100%' : '0%'];

        // Gabungkan ke samping (baris 1 = judul, baris 2 = kosong, baris 3 = header semua tabel)
        $rows = [];
        $rows[] = [
            'REKAP LAPORAN KESALAHAN BARANG - Periode '
            . $this->dari->format('d/m/Y') . ' s/d ' . $this->sampai->format('d/m/Y')
            . ' (' . $cakupan . ')',
        ];
        $rows[] = [''];

        // Row 3: Header semua tabel sejajar ke samping
        $rows[] = [
            'No', 'Tanggal', 'Waktu Input', 'ID Karyawan', 'Pelapor', 'Divisi',
            'Supplier', 'Tipe', 'No. Kontainer', 'Nama Barang', 'Jumlah', 'Satuan', 'Keterangan', 'Foto',
            '',
            'Ringkasan', 'Jumlah', 'Satuan',
            '',
            'Divisi', 'Laporan', 'Koli', 'Pcs', '%',
            '',
            'Supplier', 'Tipe', 'Laporan', 'Koli', 'Pcs', '%',
        ];

        $maxDataRows = max(
            count($detailRows) + 1,
            count($summaryRows),
            count($divRows) + 1,
            count($supRows) + 1
        );

        $this->detailEndRow = 3 + count($detailRows);
        $this->detailTotalRow = $this->detailEndRow + 1;
        $this->summaryEndRow = 3 + count($summaryRows);
        $this->divEndRow = 3 + count($divRows);
        $this->divTotalRow = $this->divEndRow + 1;
        $this->supEndRow = 3 + count($supRows);
        $this->supTotalRow = $this->supEndRow + 1;

        for ($i = 0; $i < $maxDataRows; $i++) {
            $left = $detailRows[$i] ?? ($i === count($detailRows) ? $detailTotalRowData : array_fill(0, 14, ''));
            $sum = $summaryRows[$i] ?? array_fill(0, 3, '');
            $div = $divRows[$i] ?? ($i === count($divRows) ? $divTotalData : array_fill(0, 5, ''));
            $sup = $supRows[$i] ?? ($i === count($supRows) ? $supTotalData : array_fill(0, 6, ''));

            $rows[] = array_merge($left, [''], $sum, [''], $div, [''], $sup);
        }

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
        $cellBorder = [
            'borders' => [
                'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']],
            ],
        ];

        $totalBorder = [
            'borders' => [
                'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '94A3B8']],
            ],
        ];

        // Row 1: Banner judul
        $sheet->mergeCells('A1:N1');
        $sheet->getStyle('A1:N1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 12, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1E3A5F']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(26);

        // Row 3: Header semua tabel dengan warna masing-masing
        $headerColors = [
            'A3:N3' => '1E40AF',
            'P3:R3' => '0F766E',
            'T3:X3' => '0369A1',
            'Z3:AE3' => '334155',
        ];
        foreach ($headerColors as $range => $color) {
            $sheet->getStyle($range)->applyFromArray([
                'font' => ['bold' => true, 'size' => 10, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $color]],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                'borders' => [
                    'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '475569']],
                ],
            ]);
        }
        $sheet->getRowDimension(3)->setRowHeight(24);

        // Tabel Detail (A4:N...)
        $sheet->getStyle("A4:N{$this->detailTotalRow}")->applyFromArray($cellBorder);
        $sheet->getStyle("A4:N{$this->detailTotalRow}")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle("A4:D{$this->detailEndRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle("H4:I{$this->detailEndRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle("L4:L{$this->detailEndRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle("K4:K{$this->detailTotalRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        $sheet->getStyle("N4:N{$this->detailTotalRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        $sheet->getStyle("K4:K{$this->detailTotalRow}")->getNumberFormat()->setFormatCode('#,##0');
        $sheet->getStyle("N4:N{$this->detailTotalRow}")->getNumberFormat()->setFormatCode('#,##0');
        $sheet->getStyle("J4:J{$this->detailEndRow}")->getAlignment()->setWrapText(true);
        $sheet->getStyle("M4:M{$this->detailEndRow}")->getAlignment()->setWrapText(true);
        $this->applyZebraRows($sheet, 'A', 'N', 4, $this->detailEndRow, 'EFF6FF');
        $sheet->getStyle("A{$this->detailTotalRow}:N{$this->detailTotalRow}")->applyFromArray(array_merge([
            'font' => ['bold' => true, 'color' => ['rgb' => '0F172A']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'DBEAFE']],
        ], $totalBorder));

        // Tabel Ringkasan (P4:R...)
        $sheet->getStyle("P4:R{$this->summaryEndRow}")->applyFromArray($cellBorder);
        $sheet->getStyle("P4:R{$this->summaryEndRow}")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle("Q4:Q{$this->summaryEndRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        $sheet->getStyle("Q4:Q{$this->summaryEndRow}")->getNumberFormat()->setFormatCode('#,##0');
        $this->applyZebraRows($sheet, 'P', 'R', 4, $this->summaryEndRow, 'F0FDFA');

        // Tabel Divisi (T4:X...)
        $sheet->getStyle("T4:X{$this->divTotalRow}")->applyFromArray($cellBorder);
        $sheet->getStyle("T4:X{$this->divTotalRow}")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle("U4:X{$this->divTotalRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        $sheet->getStyle("U4:W{$this->divTotalRow}")->getNumberFormat()->setFormatCode('#,##0');
        $this->applyZebraRows($sheet, 'T', 'X', 4, $this->divEndRow, 'F0F9FF');
        $sheet->getStyle("T{$this->divTotalRow}:X{$this->divTotalRow}")->applyFromArray(array_merge([
            'font' => ['bold' => true, 'color' => ['rgb' => '0F172A']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'E0F2FE']],
        ], $totalBorder));

        // Tabel Supplier (Z4:AE...)
        $sheet->getStyle("Z4:AE{$this->supTotalRow}")->applyFromArray($cellBorder);
        $sheet->getStyle("Z4:AE{$this->supTotalRow}")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle("AA4:AA{$this->supEndRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle("AB4:AE{$this->supTotalRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        $sheet->getStyle("AB4:AD{$this->supTotalRow}")->getNumberFormat()->setFormatCode('#,##0');
        $this->applyZebraRows($sheet, 'Z', 'AE', 4, $this->supEndRow, 'F8FAFC');
        $sheet->getStyle("Z{$this->supTotalRow}:AE{$this->supTotalRow}")->applyFromArray(array_merge([
            'font' => ['bold' => true, 'color' => ['rgb' => '0F172A']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'E2E8F0']],
        ], $totalBorder));

        // Freeze header & AutoFilter pada tabel utama
        $sheet->freezePane('A4');
        $sheet->setAutoFilter("A3:N{$this->detailEndRow}");

        // Lebar kolom rapi untuk kolom teks panjang & spacer
        $sheet->getColumnDimension('A')->setAutoSize(false);
        $sheet->getColumnDimension('A')->setWidth(5);
        $sheet->getColumnDimension('J')->setAutoSize(false);
        $sheet->getColumnDimension('J')->setWidth(24);
        $sheet->getColumnDimension('M')->setAutoSize(false);
        $sheet->getColumnDimension('M')->setWidth(32);
        foreach (['O', 'S', 'Y'] as $spacer) {
            $sheet->getColumnDimension($spacer)->setAutoSize(false);
            $sheet->getColumnDimension($spacer)->setWidth(3);
        }
    }

    private function applyZebraRows(Worksheet $sheet, string $startCol, string $endCol, int $startRow, int $endRow, string $stripeColor): void
    {
        for ($row = $startRow; $row <= $endRow; $row++) {
            $bg = ($row - $startRow) % 2 === 1 ? $stripeColor : 'FFFFFF';
            $sheet->getStyle("{$startCol}{$row}:{$endCol}{$row}")->applyFromArray([
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $bg]],
            ]);
        }
    }
}
