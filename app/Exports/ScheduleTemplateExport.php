<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class ScheduleTemplateExport implements FromArray, WithHeadings, WithColumnWidths, WithEvents
{
    public function array(): array
    {
        return [];
    }

    public function headings(): array
    {
        return [
            'Mata Pelajaran',
            'Guru',
            'Hari',
            'Waktu',
            'Ruangan',
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 32,
            'B' => 32,
            'C' => 18,
            'D' => 24,
            'E' => 22,
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                // Warna tab worksheet
                $sheet->getTabColor()->setRGB('263B60');

                // Tampilan header
                $sheet->getStyle('A1:E1')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'color' => ['rgb' => 'FFFFFF'],
                        'size' => 11,
                    ],
                    'fill' => [
                        'fillType' => 'solid',
                        'startColor' => ['rgb' => '263B60'],
                    ],
                    'alignment' => [
                        'horizontal' => 'center',
                        'vertical' => 'center',
                        'wrapText' => true,
                    ],
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => 'thin',
                            'color' => ['rgb' => '1E2F4D'],
                        ],
                    ],
                ]);

                // Tinggi header
                $sheet->getRowDimension(1)->setRowHeight(34);

                // Area pengisian data
                $sheet->getStyle('A2:E21')->applyFromArray([
                    'font' => [
                        'color' => ['rgb' => '334155'],
                        'size' => 10,
                    ],
                    'alignment' => [
                        'vertical' => 'center',
                    ],
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => 'thin',
                            'color' => ['rgb' => 'D8E0EA'],
                        ],
                    ],
                ]);

                // Warna selang-seling pada area pengisian
                for ($row = 2; $row <= 21; $row++) {
                    $sheet->getRowDimension($row)->setRowHeight(25);

                    if ($row % 2 === 0) {
                        $sheet->getStyle("A{$row}:E{$row}")
                            ->getFill()
                            ->setFillType('solid');

                        $sheet->getStyle("A{$row}:E{$row}")
                            ->getFill()
                            ->getStartColor()
                            ->setRGB('F1F5F9');
                    } else {
                        $sheet->getStyle("A{$row}:E{$row}")
                            ->getFill()
                            ->setFillType('solid');

                        $sheet->getStyle("A{$row}:E{$row}")
                            ->getFill()
                            ->getStartColor()
                            ->setRGB('FFFFFF');
                    }
                }

                // Perataan isi kolom
                $sheet->getStyle('A2:B21')
                    ->getAlignment()
                    ->setHorizontal('left');

                $sheet->getStyle('C2:D21')
                    ->getAlignment()
                    ->setHorizontal('center');

                $sheet->getStyle('E2:E21')
                    ->getAlignment()
                    ->setHorizontal('left');

                // Header tetap terlihat saat menggulir
                $sheet->freezePane('A2');

                // Sembunyikan garis grid bawaan Excel
                $sheet->setShowGridlines(false);
            },
        ];
    }
}