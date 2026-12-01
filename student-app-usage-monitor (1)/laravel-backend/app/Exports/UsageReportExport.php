<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class UsageReportExport implements FromArray, WithHeadings, WithStyles, ShouldAutoSize
{
    /**
     * @param  array<int, array{0: string, 1: string, 2: string, 3: string}>  $rows
     */
    public function __construct(private readonly array $rows)
    {
    }

    public function headings(): array
    {
        return [
            'Register Number',
            'Student Name',
            'Status',
            'Apps Captured',
        ];
    }

    public function array(): array
    {
        return $this->rows;
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true],
            ],
        ];
    }
}
