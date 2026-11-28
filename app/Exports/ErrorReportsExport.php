<?php

namespace App\Exports;

use App\Models\ErrorReport;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

class ErrorReportsExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithTitle
{
    private Carbon $dari;
    private Carbon $sampai;

    public function __construct(
        string $dari,
        string $sampai,
        private ?int $groupId = null,
    ) {
        $this->dari = Carbon::parse($dari)->startOfDay();
        $this->sampai = Carbon::parse($sampai)->endOfDay();
    }

    public function query()
    {
        return ErrorReport::query()
            ->with(['user', 'division', 'group', 'supplier'])
            ->whereBetween('report_date', [
                $this->dari->toDateString(),
                $this->sampai->toDateString(),
            ])
            ->when($this->groupId, fn ($q) => $q->where('group_id', $this->groupId))
            ->orderByDesc('report_date')
            ->orderByDesc('id');
    }

    public function title(): string
    {
        return 'Detail';
    }

    public function headings(): array
    {
        return [
            'Tanggal',
            'ID Karyawan',
            'Pelapor',
            'Divisi Asal',
            'Kelompok',
            'Supplier',
            'Tipe',
            'No. Kontainer',
            'Jumlah',
            'Satuan',
            'Keterangan',
        ];
    }

    public function map($report): array
    {
        return [
            $report->report_date->format('d/m/Y'),
            $report->user?->employee_id,
            $report->user?->name,
            $report->division?->name,
            $report->group?->name,
            $report->supplier?->name,
            ucfirst((string) $report->supplier?->type),
            $report->container_number,
            $report->quantity,
            $report->unit,
            $report->notes,
        ];
    }
}