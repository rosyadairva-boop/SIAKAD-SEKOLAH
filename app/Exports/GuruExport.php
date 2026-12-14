<?php

namespace App\Exports;

use App\Models\User;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class GuruExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    public function collection(): Collection
    {
        return User::where('role', 'guru')
            ->with('teacher')
            ->get()
            ->map(function ($guru) {
                return [
                    $guru->teacher?->nip,
                    $guru->name,
                    $guru->email,
                ];
            });
    }

    public function headings(): array
    {
        return [
            'NIP',
            'Nama Lengkap',
            'Email',
        ];
    }
}