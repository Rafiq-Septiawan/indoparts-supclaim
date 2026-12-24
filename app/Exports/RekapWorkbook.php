<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class RekapWorkbook implements WithMultipleSheets
{
    public function __construct(
        private string $dari,
        private string $sampai,
        private ?int $divisionId = null,
    ) {}

    public function sheets(): array
    {
        return [
            new ErrorReportsExport($this->dari, $this->sampai, $this->divisionId),
        ];
    }
}
