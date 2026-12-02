<?php

namespace App\Exports;

use App\Models\Division;
use App\Models\ErrorReport;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RingkasanSheet implements FromArray, WithTitle, ShouldAutoSize, WithStyles
{
    // Berapa supplier yang ditampilkan di daftar teratas
    private const TOP_SUPPLIER = 5;

    private string $dari;
    private string $sampai;

    public function __construct(
        string $dari,
        string $sampai,
        private ?int $divisionId = null,
    ) {
        $this->dari = Carbon::parse($dari)->toDateString();
        $this->sampai = Carbon::parse($sampai)->toDateString();
    }

    // Filter yang sama dengan sheet Detail: rentang tanggal + (opsional) divisi
    private function baseQuery()
    {
        return ErrorReport::query()
            ->whereBetween('report_date', [$this->dari, $this->sampai])
            ->when($this->divisionId, fn ($q) => $q->where('division_id', $this->divisionId));
    }

    public function title(): string
    {
        return 'Ringkasan';
    }

    public function array(): array
    {
        $cakupan = $this->divisionId
            ? 'Divisi ' . Division::find($this->divisionId)?->name
            : 'Semua divisi';

        $rows = [
            ['REKAP LAPORAN KESALAHAN BARANG'],
            [
                'Periode',
                Carbon::parse($this->dari)->format('d/m/Y')
                    . ' s/d '
                    . Carbon::parse($this->sampai)->format('d/m/Y'),
            ],
            ['Cakupan', $cakupan],
            [],
            ['Total laporan', $this->baseQuery()->count()],
            ['Total jumlah (Koli)', (int) $this->baseQuery()->where('unit', 'koli')->sum('quantity')],
            ['Total jumlah (Pcs)', (int) $this->baseQuery()->where('unit', 'pcs')->sum('quantity')],
            [],
            ['Supplier dengan laporan terbanyak'],
            ['Supplier', 'Tipe', 'Jumlah Laporan'],
        ];

        $top = $this->baseQuery()
            ->select('supplier_id', DB::raw('COUNT(*) as total'))
            ->groupBy('supplier_id')
            ->orderByDesc('total')
            ->orderBy('supplier_id')
            ->limit(self::TOP_SUPPLIER)
            ->with('supplier')
            ->get();

        if ($top->isEmpty()) {
            $rows[] = ['Belum ada laporan pada periode ini'];
        }

        foreach ($top as $item) {
            $rows[] = [
                $item->supplier?->name,
                ucfirst((string) $item->supplier?->type),
                $item->total,
            ];
        }

        return $rows;
    }

    public function styles(Worksheet $sheet): array
    {
        // Baris 1 = judul, baris 9 = judul bagian, baris 10 = header tabel
        return [
            1 => ['font' => ['bold' => true, 'size' => 14]],
            9 => ['font' => ['bold' => true]],
            10 => ['font' => ['bold' => true]],
        ];
    }
}