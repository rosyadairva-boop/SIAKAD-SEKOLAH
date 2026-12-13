{{-- resources/views/admin/students/alumni-year.blade.php --}}

<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">
            Daftar Alumni
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
            <div class="rounded-2xl bg-white p-6 shadow-sm sm:p-8">

                @php
                    $belumDitentukan = $year === 'belum-ditentukan';
                @endphp

                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium text-blue-700">
                            Data Alumni
                        </p>

                        <h1 class="mt-1 text-2xl font-extrabold text-[#1f3057]">
                            {{ $belumDitentukan ? 'Tahun Belum Ditentukan' : 'Alumni ' . $year }}
                        </h1>

                        <p class="mt-1 text-sm text-slate-500">
                            Daftar siswa yang berstatus alumni.
                        </p>
                    </div>

                    <a href="{{ route('admin.students.alumni') }}"
                       class="rounded-lg border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                        ← Kembali ke Data Alumni
                    </a>
                </div>

                <form method="GET"
                      action="{{ route('admin.students.alumni.year', ['year' => $year]) }}"
                      class="mt-7 flex flex-wrap gap-3">

                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Cari NIS atau nama alumni..."
                           class="w-full max-w-md rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">

                    <button type="submit"
                            class="rounded-lg bg-[#234a7d] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#1c3c66]">
                        Cari
                    </button>

                    @if (request('search'))
                        <a href="{{ route('admin.students.alumni.year', ['year' => $year]) }}"
                           class="rounded-lg bg-slate-100 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-200">
                            Reset
                        </a>
                    @endif
                </form>

                <div class="mt-6 overflow-x-auto rounded-xl border border-slate-200">
                    <table class="min-w-full text-sm">
                        <thead class="bg-[#1f3258] text-white">
                            <tr>
                                <th class="px-5 py-4 text-left">No</th>
                                <th class="px-5 py-4 text-left">NIS</th>
                                <th class="px-5 py-4 text-left">Nama Alumni</th>
                                <th class="px-5 py-4 text-left">Jenis Kelamin</th>
                                <th class="px-5 py-4 text-left">Riwayat Kelas</th>
                                <th class="px-5 py-4 text-left">Detail</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-200">
                            @forelse ($students as $student)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-5 py-4 text-slate-600">
                                        {{ $students->firstItem() + $loop->index }}
                                    </td>

                                    <td class="px-5 py-4">
                                        {{ $student->nis }}
                                    </td>

                                    <td class="px-5 py-4 font-semibold text-[#1f3057]">
                                        {{ $student->name }}
                                    </td>

                                    <td class="px-5 py-4 text-slate-600">
                                        {{ $student->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}
                                    </td>

                                    <td class="px-5 py-4 text-slate-600">
                                        @if ($student->classHistories->isNotEmpty())
                                            {{ $student->classHistories->pluck('grade_level')->unique()->implode(', ') }}
                                        @else
                                            Belum tersedia
                                        @endif
                                    </td>

                                    <td class="px-5 py-4">
                                        <a href="{{ route('admin.students.show', $student->id) }}"
                                           class="font-semibold text-blue-700 hover:underline">
                                            Lihat Detail →
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-5 py-10 text-center text-slate-500">
                                        Tidak ada data alumni pada kelompok ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-5">
                    {{ $students->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>