<?php

namespace App\Exports;

use App\Models\SchoolClass;
use App\Models\Schedule;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class ScheduleByClassExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    protected SchoolClass $schoolClass;

    public function __construct(SchoolClass $schoolClass)
    {
        $this->schoolClass = $schoolClass;
    }

    public function collection(): Collection
    {
        return Schedule::with(['subject', 'teacher'])
            ->where('class_id', $this->schoolClass->id)
            ->orderByRaw("FIELD(day, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu')")
            ->orderBy('start_time')
            ->get();
    }

    public function headings(): array
    {
        return [
            'Mata Pelajaran',
            'Guru',
            'Hari',
            'Waktu Mulai',
            'Waktu Selesai',
            'Ruangan',
        ];
    }

    public function map($schedule): array
    {
        return [
            $schedule->subject->name ?? '-',
            $schedule->teacher->name ?? '-',
            $schedule->day,
            $schedule->start_time,
            $schedule->end_time,
            $schedule->room ?? '-',
        ];
    }
}