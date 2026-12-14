<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Data Kelas
        </h2>
    </x-slot>

    @php
        $jumlahMurid = $schoolClass->students->count();
        $jumlahJadwal = $schoolClass->schedules->count();
    @endphp

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="overflow-hidden rounded-2xl bg-white shadow-sm">

                {{-- HEADER DETAIL --}}
                <div class="bg-gradient-to-r from-[#1f3258] to-[#31578a] px-6 py-8 sm:px-8">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                        <div>
                            <div class="mb-3 inline-flex items-center gap-2 rounded-full bg-white/15 px-3 py-1.5 text-xs font-semibold text-white">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                          d="M3 7h18M5 7v13h14V7M9 7V4h6v3"/>
                                </svg>
                                INFORMASI KELAS
                            </div>

                            <h1 class="text-2xl font-bold text-white sm:text-3xl">
                                Kelas {{ $schoolClass->class_name }}
                            </h1>

                            <p class="mt-2 text-sm text-blue-100">
                                Informasi lengkap kelas dan data akademik murid.
                            </p>
                        </div>

                        <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-white/15">
                            <svg class="h-9 w-9 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"
                                      d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2m6-10a4 4 0 100-8 4 4 0 000 8zm14 10v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/>
                            </svg>
                        </div>

                    </div>
                </div>

                <div class="p-6 sm:p-8">

                    {{-- RINGKASAN INFORMASI --}}
                    <div class="mb-8">
                        <h3 class="mb-4 text-lg font-bold text-[#1f3258]">
                            Ringkasan Informasi
                        </h3>

                        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">

                            {{-- Nama Kelas --}}
                            <div class="rounded-xl border border-blue-100 bg-blue-50/60 p-5">
                                <div class="mb-3 flex h-11 w-11 items-center justify-center rounded-xl bg-blue-100 text-[#234a7d]">
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                              d="M4 5h16M4 10h16M4 15h10M4 20h10"/>
                                    </svg>
                                </div>

                                <p class="text-sm font-medium text-slate-500">Nama Kelas</p>
                                <p class="mt-1 text-2xl font-bold text-[#1f3258]">
                                    {{ $schoolClass->class_name ?? '-' }}
                                </p>
                            </div>

                            {{-- Tingkat --}}
                            <div class="rounded-xl border border-indigo-100 bg-indigo-50/60 p-5">
                                <div class="mb-3 flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-100 text-indigo-700">
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                              d="M12 3L2 8l10 5 10-5-10-5zM5 10v6l7 4 7-4v-6"/>
                                    </svg>
                                </div>

                                <p class="text-sm font-medium text-slate-500">Tingkat</p>
                                <p class="mt-1 text-2xl font-bold text-[#1f3258]">
                                    {{ $schoolClass->grade ?? '-' }}
                                </p>
                            </div>

                            {{-- Tahun Ajaran --}}
                            <div class="rounded-xl border border-sky-100 bg-sky-50/60 p-5">
                                <div class="mb-3 flex h-11 w-11 items-center justify-center rounded-xl bg-sky-100 text-sky-700">
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                              d="M8 2v4m8-4v4M3 10h18M5 4h14a2 2 0 012 2v14H3V6a2 2 0 012-2z"/>
                                    </svg>
                                </div>

                                <p class="text-sm font-medium text-slate-500">Tahun Ajaran</p>
                                <p class="mt-1 text-xl font-bold text-[#1f3258]">
                                    {{ $schoolClass->academic_year ?? '-' }}
                                </p>
                            </div>

                        </div>
                    </div>

                    {{-- DAFTAR MURID --}}
                    <div class="mb-8">

                        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <h3 class="text-lg font-bold text-[#1f3258]">
                                    Daftar Murid
                                </h3>
                                <p class="mt-1 text-sm text-slate-500">
                                    Daftar murid yang terdaftar pada kelas ini.
                                </p>
                            </div>

                            <span class="inline-flex items-center gap-2 rounded-full bg-blue-50 px-4 py-2 text-sm font-bold text-[#234a7d]">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                          d="M17 20h5v-2a4 4 0 00-5-3.87M9 20H2v-2a4 4 0 017.75-1.25M15 7a4 4 0 11-8 0 4 4 0 018 0zm6 4a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                {{ $jumlahMurid }} Murid
                            </span>
                        </div>

                        @if($jumlahMurid > 0)
                            <div class="overflow-hidden rounded-xl border border-slate-200">

                                <div class="overflow-x-auto">
                                    <table class="min-w-full text-sm">
                                        <thead class="bg-[#1f3258] text-white">
                                            <tr>
                                                <th class="w-16 px-5 py-4 text-left font-semibold">No.</th>
                                                <th class="px-5 py-4 text-left font-semibold">NIS</th>
                                                <th class="px-5 py-4 text-left font-semibold">Nama Murid</th>
                                            </tr>
                                        </thead>

                                        <tbody class="divide-y divide-slate-100 bg-white">
                                            @foreach($schoolClass->students as $student)
                                                <tr class="transition hover:bg-blue-50/60">
                                                    <td class="px-5 py-4 text-slate-500">
                                                        {{ $loop->iteration }}
                                                    </td>

                                                    <td class="px-5 py-4 font-medium text-slate-600">
                                                        {{ $student->nis ?? '-' }}
                                                    </td>

                                                    <td class="px-5 py-4 font-semibold text-[#1f3258]">
                                                        {{ $student->name ?? '-' }}
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                            </div>
                        @else
                            <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50 px-5 py-10 text-center">
                                <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-full bg-slate-100">
                                    <svg class="h-7 w-7 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"
                                              d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2m6-10a4 4 0 100-8 4 4 0 000 8zm14 10v-2a4 4 0 00-3-3.87"/>
                                    </svg>
                                </div>

                                <p class="font-semibold text-slate-700">
                                    Belum Ada Murid
                                </p>
                                <p class="mt-1 text-sm text-slate-500">
                                    Belum ada murid yang terdaftar di kelas ini.
                                </p>
                            </div>
                        @endif

                    </div>

                    {{-- JADWAL PELAJARAN --}}
                    <div class="mb-8">

                        <div class="mb-4">
                            <h3 class="text-lg font-bold text-[#1f3258]">
                                Jadwal Pelajaran
                            </h3>
                            <p class="mt-1 text-sm text-slate-500">
                                Ringkasan jumlah jadwal pelajaran kelas.
                            </p>
                        </div>

                        <div class="flex flex-col gap-4 rounded-xl border border-slate-200 bg-slate-50 p-5 sm:flex-row sm:items-center sm:justify-between">

                            <div class="flex items-center gap-4">
                                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-blue-100 text-[#234a7d]">
                                    <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                              d="M8 2v4m8-4v4M3 10h18M5 4h14a2 2 0 012 2v14H3V6a2 2 0 012-2zM8 14h3m-3 4h3"/>
                                    </svg>
                                </div>

                                <div>
                                    <p class="font-semibold text-slate-800">
                                        Total Jadwal Pelajaran
                                    </p>
                                    <p class="mt-1 text-sm text-slate-500">
                                        Jumlah jadwal yang terdaftar untuk kelas ini.
                                    </p>
                                </div>
                            </div>

                            <div class="sm:text-right">
                                <p class="text-3xl font-extrabold text-[#1f3258]">
                                    {{ $jumlahJadwal }}
                                </p>
                                <p class="text-xs font-medium text-slate-500">
                                    Jadwal
                                </p>
                            </div>

                        </div>
                    </div>

                    {{-- TOMBOL AKSI --}}
                    <div class="flex flex-col-reverse gap-3 border-t border-slate-200 pt-6 sm:flex-row sm:items-center sm:justify-between">

                        <a href="{{ route('admin.classes.index') }}"
                           class="inline-flex items-center justify-center gap-2 rounded-lg bg-slate-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-slate-700">

                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                      d="M15 19l-7-7 7-7"/>
                            </svg>

                            Kembali
                        </a>

                        <div class="flex flex-col gap-3 sm:flex-row">

                            @if (Route::has('admin.classes.edit'))
                                <a href="{{ route('admin.classes.edit', $schoolClass->id) }}"
                                   class="inline-flex items-center justify-center gap-2 rounded-lg bg-amber-400 px-5 py-3 text-sm font-bold text-amber-950 transition hover:bg-amber-500">

                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                              d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.5-9.5a2.12 2.12 0 013 3L11 16l-4 1 1-4 9.5-9.5z"/>
                                    </svg>

                                    Edit Kelas
                                </a>
                            @endif

                            <form action="{{ route('admin.classes.destroy', $schoolClass->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus data kelas ini?');">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-red-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-red-700">

                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4h6v3m-9 0h12"/>
                                    </svg>

                                    Hapus Kelas
                                </button>
                            </form>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>