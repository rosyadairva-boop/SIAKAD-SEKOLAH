<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#1E325C] text-white">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5"
                    fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/>
                </svg>
            </div>
            <div>
                <h2 class="text-lg font-bold text-[#1E325C] sm:text-xl">
                    Manajemen Jadwal Pelajaran
                </h2>
                <p class="text-xs text-gray-500">
                    Pengelolaan jadwal akademik sekolah
                </p>
            </div>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50 py-8 sm:py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Notifikasi --}}
            @if (session('success'))
                <div class="mb-6 flex items-start gap-3 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800 shadow-sm">
                    <svg class="mt-0.5 h-5 w-5 flex-shrink-0" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800 shadow-sm">
                    <svg class="mt-0.5 h-5 w-5 flex-shrink-0" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 9v4m0 4h.01M10.3 3.9L1.8 18.5A1.7 1.7 0 003.3 21h17.4a1.7 1.7 0 001.5-2.5L13.7 3.9a2 2 0 00-3.4 0z"/>
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            {{-- Header halaman --}}
            <div class="mb-8 overflow-hidden rounded-2xl bg-[#1E325C] shadow-lg">
                <div class="relative px-6 py-8 sm:px-9 sm:py-10">
                    <div class="absolute -right-10 -top-20 h-64 w-64 rounded-full border-[30px] border-white/5"></div>
                    <div class="absolute -bottom-24 right-36 h-48 w-48 rounded-full bg-white/5"></div>

                    <div class="relative z-10 max-w-2xl">
                        <span class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1.5 text-xs font-semibold uppercase tracking-wider text-blue-100">
                            <span class="h-2 w-2 rounded-full bg-green-400"></span>
                            Sistem Informasi Akademik
                        </span>

                        <h1 class="mt-5 text-2xl font-bold text-white sm:text-3xl">
                            Data Jadwal Pelajaran
                        </h1>

                        <p class="mt-3 text-sm leading-relaxed text-blue-100 sm:text-base">
                            Kelola dan pantau jadwal pelajaran berdasarkan tingkat pendidikan
                            dan rombongan belajar secara terstruktur.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Informasi dan petunjuk --}}
            <div class="mb-6 flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
                <div>
                    <h2 class="text-lg font-bold text-slate-800">
                        Pilih Tingkat Pendidikan
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Pilih salah satu tingkat untuk melihat daftar rombongan belajar.
                    </p>
                </div>

                <div class="inline-flex w-fit items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-600">
                    <svg class="h-4 w-4 text-[#1E325C]" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Tahun Ajaran Aktif
                </div>
            </div>

            {{-- Kartu tingkat --}}
            <div class="grid grid-cols-1 gap-5 md:grid-cols-3">

                @foreach ([
                    'X' => ['label' => 'Kelas 10', 'description' => 'Tingkat awal pendidikan menengah atas.'],
                    'XI' => ['label' => 'Kelas 11', 'description' => 'Tingkat lanjutan pendidikan menengah atas.'],
                    'XII' => ['label' => 'Kelas 12', 'description' => 'Tingkat akhir pendidikan menengah atas.'],
                ] as $grade => $item)

                    <a href="{{ route('admin.schedules.grade', ['grade' => $grade]) }}"
                        class="group relative flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-[#1E325C]/40 hover:shadow-xl">

                        {{-- Garis aksen --}}
                        <div class="absolute left-0 top-0 h-1 w-full bg-[#1E325C] transition-all duration-300 group-hover:h-1.5"></div>

                        <div class="flex items-start justify-between">
                            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-[#1E325C] text-white shadow-md transition duration-300 group-hover:scale-105 group-hover:bg-[#294779]">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="h-7 w-7" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/>
                                </svg>
                            </div>

                            <span class="rounded-lg bg-blue-50 px-3 py-1.5 text-xs font-bold text-[#1E325C]">
                                Tingkat {{ $grade }}
                            </span>
                        </div>

                        <div class="mt-6">
                            <h3 class="text-xl font-bold text-slate-800 transition group-hover:text-[#1E325C]">
                                {{ $item['label'] }}
                            </h3>
                            <p class="mt-2 min-h-[42px] text-sm leading-relaxed text-slate-500">
                                {{ $item['description'] }}
                            </p>
                        </div>

                        <div class="mt-6 flex items-center justify-between border-t border-slate-100 pt-5">
                            <div>
                                <p class="text-3xl font-bold tracking-tight text-[#1E325C]">
                                    {{ $classCounts[$grade] ?? 0 }}
                                </p>
                                <p class="mt-1 text-xs font-medium text-slate-500">
                                    Rombongan Belajar
                                </p>
                            </div>

                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-100 text-[#1E325C] transition duration-300 group-hover:bg-[#1E325C] group-hover:text-white">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="h-5 w-5 transition-transform group-hover:translate-x-1"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M9 5l7 7-7 7"/>
                                </svg>
                            </div>
                        </div>

                        <div class="mt-4">
                            <span class="text-xs font-semibold text-[#1E325C] transition group-hover:underline">
                                Lihat daftar rombel
                            </span>
                        </div>
                    </a>

                @endforeach

            </div>

            {{-- Informasi bawah --}}
            <div class="mt-8 rounded-xl border border-blue-100 bg-blue-50/70 p-4 sm:p-5">
                <div class="flex items-start gap-3">
                    <div class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-lg bg-white text-[#1E325C] shadow-sm">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M13 16h-1v-4h-1m1-4h.01M12 22a10 10 0 110-20 10 10 0 010 20z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-[#1E325C]">
                            Petunjuk Pengelolaan Jadwal
                        </h3>
                        <p class="mt-1 text-xs leading-relaxed text-slate-600 sm:text-sm">
                            Pilih tingkat pendidikan, kemudian pilih rombongan belajar yang ingin dikelola.
                            Pada halaman rombel, tersedia fitur tambah jadwal, impor Excel, unduh template,
                            dan ekspor jadwal.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>