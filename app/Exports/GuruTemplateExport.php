<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class GuruTemplateExport implements
    FromArray,
    WithHeadings,
    WithStyles,
    WithColumnWidths,
    WithEvents
{
    /**
     * Header kolom Excel.
     */
    public function headings(): array
    {
        return [
            'Nama Lengkap',
            'NIP',
            'Alamat Email',
            'Password',
        ];
    }

    /**
     * Template hanya berisi header.
     */
    public function array(): array
    {
        return [];
    }

    /**
     * Mengatur lebar setiap kolom.
     */
    public function columnWidths(): array
    {
        return [
            'A' => 35,
            'B' => 25,
            'C' => 35,
            'D' => 25,
        ];
    }

    /**
     * Styling header tabel.
     */
    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => [
                    'bold' => true,
                    'color' => [
                        'rgb' => 'FFFFFF',
                    ],
                    'size' => 12,
                ],
                'fill' => [
                    'fillType' => 'solid',
                    'startColor' => [
                        'rgb' => '1F3057',
                    ],
                ],
                'alignment' => [
                    'horizontal' => 'center',
                    'vertical' => 'center',
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => 'thin',
                        'color' => [
                            'rgb' => 'D1D5DB',
                        ],
                    ],
                ],
            ],
        ];
    }

    /**
     * Pengaturan tambahan worksheet.
     */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet->getDelegate();

                // Tinggi baris header.
                $sheet->getRowDimension(1)->setRowHeight(30);

                // Border untuk area pengisian data.
                $sheet->getStyle('A2:D101')->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => 'thin',
                            'color' => [
                                'rgb' => 'E2E8F0',
                            ],
                        ],
                    ],
                    'alignment' => [
                        'vertical' => 'center',
                    ],
                ]);

                // Tinggi baris untuk pengisian data.
                for ($row = 2; $row <= 101; $row++) {
                    $sheet->getRowDimension($row)->setRowHeight(23);
                }

                // Mempertahankan header ketika digulir.
                $sheet->freezePane('A2');

                // Mengaktifkan filter pada header.
                $sheet->setAutoFilter('A1:D1');

                // Format NIP sebagai teks agar angka nol di depan tidak hilang.
                $sheet->getStyle('B2:B101')
                    ->getNumberFormat()
                    ->setFormatCode('@');
            },
        ];
    }
}