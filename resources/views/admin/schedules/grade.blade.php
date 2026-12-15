<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <h2 class="text-xl font-bold text-[#1E325C]">
                Jadwal Pelajaran {{ $gradeLabel }}
            </h2>
            <p class="text-sm text-gray-500">
                Kelola jadwal berdasarkan rombongan belajar.
            </p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50 py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Tombol kembali --}}
            <div class="mb-6">
                <a href="{{ route('admin.schedules.index') }}"
                   class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-[#1E325C] hover:bg-blue-50 hover:text-[#1E325C]">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="h-5 w-5"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="2">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M15 19l-7-7 7-7"/>
                    </svg>
                    Kembali ke Data Jadwal
                </a>
            </div>

            {{-- Header halaman --}}
            <div class="relative mb-8 overflow-hidden rounded-2xl bg-[#1E325C] p-6 text-white shadow-lg md:p-8">
                <div class="relative z-10 flex flex-col gap-6 md:flex-row md:items-center md:justify-between">

                    <div class="max-w-2xl">
                        <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1.5">
                            <span class="h-2 w-2 rounded-full bg-blue-300"></span>
                            <span class="text-xs font-semibold uppercase tracking-wider text-blue-100">
                                Manajemen Jadwal Pelajaran
                            </span>
                        </div>

                        <h1 class="text-2xl font-bold tracking-tight md:text-3xl">
                            Rombongan Belajar {{ $gradeLabel }}
                        </h1>

                        <p class="mt-3 max-w-xl text-sm leading-relaxed text-blue-100 md:text-base">
                            Pilih salah satu rombongan belajar untuk melihat,
                            menambahkan, mengimpor, dan mengelola jadwal pelajaran.
                        </p>
                    </div>

                    {{-- Ringkasan --}}
                    <div class="flex min-w-[190px] items-center gap-4 rounded-2xl border border-white/15 bg-white/10 p-5 backdrop-blur-sm">
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-white/15">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-7 w-7 text-white"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="1.8">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M3 7h18M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z"/>
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M8 11h3m-3 4h8"/>
                            </svg>
                        </div>

                        <div>
                            <p class="text-3xl font-bold tabular-nums">
                                {{ $classes->count() }}
                            </p>
                            <p class="mt-1 text-xs font-medium text-blue-100">
                                Total Rombongan Belajar
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Dekorasi --}}
                <div class="pointer-events-none absolute -right-12 -top-20 h-64 w-64 rounded-full border-[35px] border-white/5"></div>
                <div class="pointer-events-none absolute -bottom-28 right-40 h-64 w-64 rounded-full border-[35px] border-white/5"></div>
            </div>

            {{-- Notifikasi --}}
            @if (session('success'))
                <div class="mb-6 flex items-start gap-3 rounded-xl border border-green-200 bg-green-50 p-4 text-green-800 shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="mt-0.5 h-5 w-5 shrink-0"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="2">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M5 13l4 4L19 7"/>
                    </svg>
                    <p class="text-sm font-medium">{{ session('success') }}</p>
                </div>
            @endif

            {{-- Judul daftar kelas --}}
            <div class="mb-5 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h2 class="text-lg font-bold text-slate-800">
                        Daftar Rombongan Belajar
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Pilih kelas untuk membuka halaman jadwal pelajaran.
                    </p>
                </div>

                <span class="text-sm font-medium text-slate-500">
                    Tingkat {{ $grade }}
                </span>
            </div>

            {{-- Daftar kartu kelas --}}
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">

                @forelse ($classes as $class)

                    <a href="{{ route('admin.schedules.class', [
                            'grade' => $grade,
                            'schoolClass' => $class->id
                        ]) }}"
                       class="group flex flex-col rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition duration-200 hover:-translate-y-1 hover:border-[#1E325C] hover:shadow-lg">

                        {{-- Bagian atas kartu --}}
                        <div class="flex items-center justify-between">
                            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-50 text-[#1E325C] transition group-hover:bg-[#1E325C] group-hover:text-white">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="h-7 w-7"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor"
                                     stroke-width="1.7">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M4 6h16M4 12h16M4 18h16"/>
                                </svg>
                            </div>

                            <span class="inline-flex items-center gap-1.5 rounded-lg bg-green-50 px-3 py-2 text-xs font-bold text-green-700">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="h-4 w-4"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor"
                                     stroke-width="2">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/>
                                </svg>
                                {{ $class->schedules_count }} Jadwal
                            </span>
                        </div>

                        {{-- Informasi kelas --}}
                        <div class="mt-7">
                            <p class="text-xs font-bold uppercase tracking-wider text-blue-700">
                                Rombongan Belajar
                            </p>

                            <h3 class="mt-2 text-2xl font-bold text-slate-800 transition group-hover:text-[#1E325C]">
                                {{ $class->class_name }}
                            </h3>

                            <div class="mt-4 flex items-center gap-2 text-sm text-slate-500">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="h-4 w-4 shrink-0"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor"
                                     stroke-width="1.8">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/>
                                </svg>
                                <span>
                                    Tahun Ajaran
                                    <span class="font-semibold text-slate-700">
                                        {{ $class->academic_year }}
                                    </span>
                                </span>
                            </div>
                        </div>

                        {{-- Bagian bawah kartu --}}
                        <div class="mt-7 flex items-center justify-between border-t border-slate-100 pt-5">
                            <span class="text-sm font-bold text-[#1E325C]">
                                Lihat Jadwal Kelas
                            </span>

                            <div class="flex h-9 w-9 items-center justify-center rounded-full bg-blue-50 text-[#1E325C] transition group-hover:translate-x-1 group-hover:bg-[#1E325C] group-hover:text-white">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="h-5 w-5"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor"
                                     stroke-width="2">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M9 5l7 7-7 7"/>
                                </svg>
                            </div>
                        </div>
                    </a>

                @empty

                    {{-- Tampilan ketika belum ada kelas --}}
                    <div class="col-span-full rounded-2xl border-2 border-dashed border-slate-200 bg-white px-6 py-16 text-center">
                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-50 text-[#1E325C]">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-8 w-8"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="1.7">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </div>

                        <h3 class="mt-5 text-lg font-bold text-slate-800">
                            Belum Ada Rombongan Belajar
                        </h3>

                        <p class="mx-auto mt-2 max-w-md text-sm leading-relaxed text-slate-500">
                            Data kelas untuk {{ $gradeLabel }} belum tersedia.
                            Silakan tambahkan data kelas terlebih dahulu melalui menu Data Kelas.
                        </p>
                    </div>

                @endforelse

            </div>

            {{-- Informasi bantuan --}}
            @if ($classes->isNotEmpty())
                <div class="mt-8 flex items-start gap-3 rounded-xl border border-blue-100 bg-blue-50 p-5">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="mt-0.5 h-5 w-5 shrink-0 text-[#1E325C]"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="2">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M12 18h.01M12 14a4 4 0 10-4-4"/>
                        <circle cx="12" cy="12" r="9"/>
                    </svg>

                    <div>
                        <p class="text-sm font-bold text-[#1E325C]">
                            Informasi
                        </p>
                        <p class="mt-1 text-sm leading-relaxed text-slate-600">
                            Klik kartu rombongan belajar untuk membuka jadwal kelas.
                            Pada halaman tersebut, Anda dapat menambahkan jadwal secara manual,
                            mengimpor jadwal melalui Excel, mengunduh template, dan mengekspor data jadwal.
                        </p>
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>