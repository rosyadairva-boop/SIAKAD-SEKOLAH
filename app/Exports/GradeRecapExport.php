<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class GradeRecapExport extends DefaultValueBinder implements
    FromArray,
    ShouldAutoSize,
    WithStyles,
    WithCustomValueBinder
{
    protected array $rows = [];

    protected int $columnCount = 6;
    protected int $infoStartRow = 3;
    protected int $infoEndRow = 2;
    protected int $headerRow = 10;
    protected int $firstDataRow = 11;
    protected int $lastDataRow = 10;
    protected int $totalRow = 11;

    /**
     * $rows memakai susunan lama dari controller:
     * [0] judul, [1..n] info kelompok (label, nilai), lalu header tabel
     * (diawali "No."), lalu data siswa.
     * Susunan baru dibuat di sini, jadi controller tidak perlu diubah.
     */
    public function __construct(array $rows)
    {
        $this->rows = $this->arrangeRows($rows);
    }

    protected function arrangeRows(array $source): array
    {
        $source = array_values($source);

        // Cari baris header (kolom pertama = "No.")
        $headerIndex = 7;
        foreach ($source as $i => $row) {
            if (is_array($row) && trim((string) ($row[0] ?? '')) === 'No.') {
                $headerIndex = $i;
                break;
            }
        }

        $titleRow = $source[0] ?? [];
        $title = trim((string) ($titleRow[0] ?? '')) ?: 'REKAP NILAI SISWA';

        // Info kelompok: label | : | nilai
        $info = [];
        for ($i = 1; $i < $headerIndex; $i++) {
            $row = $source[$i] ?? [];
            $label = trim((string) ($row[0] ?? ''));

            if ($label === '') {
                continue;
            }

            $info[] = [$label, ':', $row[1] ?? ''];
        }

        $header = array_values($source[$headerIndex] ?? []);

        // Data siswa (lewati baris kosong dan baris "Jumlah ...")
        $data = [];
        foreach (array_slice($source, $headerIndex + 1) as $row) {
            if (!is_array($row)) {
                continue;
            }

            $filled = array_filter($row, fn ($c) => $c !== null && $c !== '');
            if (count($filled) === 0) {
                continue;
            }

            if (stripos(trim((string) ($row[0] ?? '')), 'Jumlah') === 0) {
                continue;
            }

            $data[] = array_values($row);
        }

        // Posisi baris
        $this->columnCount = max(count($header), 3);
        $this->infoStartRow = 3;
        $this->infoEndRow = 2 + count($info);
        $this->headerRow = $this->infoEndRow + 2;
        $this->firstDataRow = $this->headerRow + 1;
        $this->lastDataRow = $this->headerRow + count($data);
        $this->totalRow = $this->lastDataRow + 1;

        // Susunan akhir
        $out = [];
        $out[] = [$title];
        $out[] = [null];

        foreach ($info as $row) {
            $out[] = $row;
        }

        $out[] = [null];
        $out[] = $header;

        foreach ($data as $row) {
            $out[] = $row;
        }

        $out[] = ['Jumlah Siswa: ' . count($data)];

        return $out;
    }

    public function array(): array
    {
        return $this->rows;
    }

    public function bindValue(Cell $cell, $value): bool
    {
        // Kolom B pada baris data adalah kolom NIS (disimpan sebagai teks).
        if (
            $cell->getColumn() === 'B'
            && $cell->getRow() >= $this->firstDataRow
            && $cell->getRow() <= $this->lastDataRow
        ) {
            $cell->setValueExplicit(
                (string) $value,
                DataType::TYPE_STRING
            );

            return true;
        }

        return parent::bindValue($cell, $value);
    }

    public function styles(Worksheet $sheet): array
    {
        $last = Coordinate::stringFromColumnIndex($this->columnCount);

        $navy = '1E3A8A';
        $softBlue = 'EEF3FD';
        $boxLine = '9DB2E0';
        $innerLine = 'D6E0F5';
        $gridLine = '000000';

        $infoStart = $this->infoStartRow;
        $infoEnd = $this->infoEndRow;
        $headerRow = $this->headerRow;
        $firstData = $this->firstDataRow;
        $lastData = $this->lastDataRow;

        /* ---------- Judul ---------- */
        $sheet->mergeCells("A1:{$last}1");
        $sheet->getRowDimension(1)->setRowHeight(30);
        $sheet->getStyle('A1')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 16,
                'color' => ['rgb' => $navy],
            ],
            'alignment' => [
                'horizontal' => 'left',
                'vertical' => 'center',
            ],
        ]);

        /* ---------- Kotak informasi (baris 1 s.d. info terakhir) ---------- */
        $sheet->getStyle("A1:{$last}{$infoEnd}")->applyFromArray([
            'fill' => [
                'fillType' => 'solid',
                'startColor' => ['rgb' => $softBlue],
            ],
            'borders' => [
                'outline' => [
                    'borderStyle' => 'thin',
                    'color' => ['rgb' => $boxLine],
                ],
                'horizontal' => [
                    'borderStyle' => 'thin',
                    'color' => ['rgb' => $innerLine],
                ],
            ],
        ]);

        if ($infoEnd >= $infoStart) {
            for ($r = $infoStart; $r <= $infoEnd; $r++) {
                $sheet->mergeCells("C{$r}:{$last}{$r}");
                $sheet->getRowDimension($r)->setRowHeight(20);
            }

            // Label tebal
            $sheet->getStyle("A{$infoStart}:A{$infoEnd}")->applyFromArray([
                'font' => ['bold' => true],
                'alignment' => ['vertical' => 'center'],
            ]);

            // Titik dua di tengah
            $sheet->getStyle("B{$infoStart}:B{$infoEnd}")->applyFromArray([
                'alignment' => [
                    'horizontal' => 'center',
                    'vertical' => 'center',
                ],
                'borders' => [
                    'left' => [
                        'borderStyle' => 'thin',
                        'color' => ['rgb' => $innerLine],
                    ],
                    'right' => [
                        'borderStyle' => 'thin',
                        'color' => ['rgb' => $innerLine],
                    ],
                ],
            ]);

            // Nilai
            $sheet->getStyle("C{$infoStart}:{$last}{$infoEnd}")->applyFromArray([
                'alignment' => [
                    'horizontal' => 'left',
                    'vertical' => 'center',
                ],
            ]);
        }

        /* ---------- Header tabel ---------- */
        $sheet->getRowDimension($headerRow)->setRowHeight(24);
        $sheet->getStyle("A{$headerRow}:{$last}{$headerRow}")->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => 'solid',
                'startColor' => ['rgb' => $navy],
            ],
            'alignment' => [
                'horizontal' => 'center',
                'vertical' => 'center',
                'wrapText' => true,
            ],
        ]);

        /* ---------- Data siswa ---------- */
        $total = $this->totalRow;

        // Garis hitam untuk seluruh tabel (header, data, dan jumlah siswa)
        $sheet->getStyle("A{$headerRow}:{$last}{$total}")->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => 'thin',
                    'color' => ['rgb' => $gridLine],
                ],
            ],
        ]);

        if ($lastData >= $firstData) {
            $sheet->getStyle("A{$firstData}:{$last}{$lastData}")->applyFromArray([
                'alignment' => [
                    'horizontal' => 'center',
                    'vertical' => 'center',
                ],
            ]);

            for ($r = $firstData; $r <= $lastData; $r++) {
                $sheet->getRowDimension($r)->setRowHeight(20);
            }
        }

        /* ---------- Jumlah siswa (satu sel, bagian dari tabel) ---------- */
        if ($this->columnCount > 1) {
            $sheet->mergeCells("A{$total}:{$last}{$total}");
        }
        $sheet->getRowDimension($total)->setRowHeight(22);

        $sheet->getStyle("A{$total}:{$last}{$total}")->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => $navy]],
            'fill' => [
                'fillType' => 'solid',
                'startColor' => ['rgb' => $softBlue],
            ],
            'alignment' => [
                'horizontal' => 'left',
                'vertical' => 'center',
                'indent' => 1,
            ],
        ]);

        return [];
    }
}