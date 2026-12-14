<?php

namespace App\Exports;

use App\Models\Subject;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class SubjectExport implements FromCollection, WithHeadings, WithMapping
{
    protected string $grade;

    public function __construct(string $grade)
    {
        $this->grade = strtoupper($grade);
    }

    public function collection(): Collection
    {
        return Subject::where('grade', $this->grade)
            ->orderBy('name')
            ->get();
    }

    public function headings(): array
    {
        return [
            'Kode',
            'Nama Mata Pelajaran',
            'Deskripsi',
        ];
    }

    public function map($subject): array
    {
        return [
            $subject->code,
            $subject->name,
            $subject->description,
        ];
    }
}