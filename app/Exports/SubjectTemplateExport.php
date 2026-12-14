<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SubjectTemplateExport implements FromArray, WithHeadings, WithStyles
{
    public function array(): array
    {
        return [];
    }

    public function headings(): array
    {
        return [
            'Kode',
            'Nama Mata Pelajaran',
            'Deskripsi',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        $sheet->getStyle('A1:C1')->getFont()->setBold(true);

        $sheet->getStyle('A1:C1')->getAlignment()
            ->setHorizontal('center');

        $sheet->getStyle('A1:C1')->getFill()
            ->setFillType('solid')
            ->getStartColor()
            ->setARGB('FFDCE6F1');

        $sheet->getColumnDimension('A')->setWidth(20);
        $sheet->getColumnDimension('B')->setWidth(35);
        $sheet->getColumnDimension('C')->setWidth(45);

        $sheet->getStyle('A2:A1000')
            ->getNumberFormat()
            ->setFormatCode('@');

        return [];
    }
}