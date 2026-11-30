<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class RekapWorkbook implements WithMultipleSheets
{
    public function __construct(
        private string $dari,
        private string $sampai,
        private ?int $groupId = null,
    ) {}

    // Urutan di sini = urutan tab di Excel
    public function sheets(): array
    {
        return [
            new RingkasanSheet($this->dari, $this->sampai, $this->groupId),
            new ErrorReportsExport($this->dari, $this->sampai, $this->groupId),
        ];
    }
}