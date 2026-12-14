{{-- resources/views/admin/students/index.blade.php --}}

<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">
            Kelola Data Murid
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                {{-- HEADER HALAMAN --}}
                <div class="relative overflow-hidden bg-[#1f3057] px-6 py-8 sm:px-9 sm:py-9">
                    <div class="relative z-10 max-w-2xl">
                        <span class="inline-flex items-center rounded-full border border-white/20 bg-white/10 px-3 py-1 text-xs font-semibold tracking-wide text-blue-100">
                            ADMINISTRASI SEKOLAH
                        </span>

                        <h1 class="mt-4 text-2xl font-extrabold text-white sm:text-3xl">
                            Data Murid
                        </h1>

                        <p class="mt-3 text-sm leading-7 text-slate-200 sm:text-base">
                            Pilih kategori data murid yang ingin dikelola.
                            Pengelolaan data siswa dapat dilakukan melalui
                            masing-masing kategori.
                        </p>
                    </div>

                    {{-- DEKORASI --}}
                    <div class="pointer-events-none absolute -right-10 -top-20 h-64 w-64 rounded-full border-[30px] border-white/5"></div>
                    <div class="pointer-events-none absolute -bottom-28 right-28 h-52 w-52 rounded-full border-[25px] border-white/5"></div>
                </div>

                <div class="p-6 sm:p-8">

                    {{-- NOTIFIKASI --}}
                    @if (session('success'))
                        <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-sm font-medium text-green-700">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session('error') || $errors->any())
                        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm font-medium text-red-700">
                            {{ session('error') ?? $errors->first() }}
                        </div>
                    @endif

                    {{-- JUDUL KATEGORI --}}
                    <div class="mb-6">
                        <h3 class="text-lg font-bold text-slate-800">
                            Kategori Data Murid
                        </h3>

                        <p class="mt-1 text-sm text-slate-500">
                            Pilih salah satu kategori untuk melanjutkan pengelolaan data.
                        </p>
                    </div>

                    {{-- KARTU KATEGORI --}}
                    <div class="grid items-stretch gap-6 md:grid-cols-2 xl:grid-cols-3">

                        {{-- SISWA AKTIF --}}
                        <a href="{{ route('admin.students.active') }}"
                           class="group flex min-h-[330px] flex-col rounded-2xl border border-blue-200 bg-white p-6 shadow-sm transition duration-200 hover:-translate-y-1 hover:border-blue-400 hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">

                            <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-blue-700 text-white shadow-sm transition duration-200 group-hover:scale-105">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="h-7 w-7"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor"
                                     stroke-width="1.8">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M17 20h5v-2a4 4 0 00-5-3.87M9 20H2v-2a4 4 0 015-3.87M16 3.13a4 4 0 010 7.75M8 3.13a4 4 0 000 7.75M12 14a4 4 0 100-8 4 4 0 000 8z"/>
                                </svg>
                            </div>

                            <div class="mt-6">
                                <h3 class="text-xl font-bold text-[#1f3057]">
                                    Siswa Aktif
                                </h3>

                                <p class="mt-3 text-sm leading-7 text-slate-600">
                                    Lihat dan kelola data siswa yang masih aktif
                                    berdasarkan tahun angkatan.
                                </p>
                            </div>

                            <span class="mt-auto flex w-full items-center justify-between rounded-xl bg-blue-700 px-5 py-4 text-sm font-bold text-white transition duration-200 group-hover:bg-blue-800">
                                <span>Buka Data Siswa</span>
                                <span class="text-lg transition-transform duration-200 group-hover:translate-x-1" aria-hidden="true">→</span>
                            </span>
                        </a>

                        {{-- DATA ALUMNI --}}
                        <a href="{{ route('admin.students.alumni') }}"
                           class="group flex min-h-[330px] flex-col rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition duration-200 hover:-translate-y-1 hover:border-slate-400 hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2">

                            <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-[#1f3057] text-white shadow-sm transition duration-200 group-hover:scale-105">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="h-7 w-7"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor"
                                     stroke-width="1.8">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M12 14l9-5-9-5-9 5 9 5zm0 0v6m-7-9v5c0 1.5 3.1 3 7 3s7-1.5 7-3v-5"/>
                                </svg>
                            </div>

                            <div class="mt-6">
                                <h3 class="text-xl font-bold text-[#1f3057]">
                                    Data Alumni
                                </h3>

                                <p class="mt-3 text-sm leading-7 text-slate-600">
                                    Lihat data siswa yang telah berstatus alumni
                                    beserta riwayat akademiknya.
                                </p>
                            </div>

                            <span class="mt-auto flex w-full items-center justify-between rounded-xl bg-[#1f3057] px-5 py-4 text-sm font-bold text-white transition duration-200 group-hover:bg-[#172542]">
                                <span>Buka Data Alumni</span>
                                <span class="text-lg transition-transform duration-200 group-hover:translate-x-1" aria-hidden="true">→</span>
                            </span>
                        </a>

                        {{-- SISWA BERHENTI --}}
                        <a href="{{ route('admin.students.stopped') }}"
                           class="group flex min-h-[330px] flex-col rounded-2xl border border-amber-200 bg-white p-6 shadow-sm transition duration-200 hover:-translate-y-1 hover:border-amber-400 hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2">

                            <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-amber-600 text-white shadow-sm transition duration-200 group-hover:scale-105">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="h-7 w-7"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor"
                                     stroke-width="1.8">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M12 9v4m0 4h.01M10.3 3.86L1.82 18a2 2 0 001.7 3h16.96a2 2 0 001.7-3L13.7 3.86a2 2 0 00-3.4 0z"/>
                                </svg>
                            </div>

                            <div class="mt-6">
                                <h3 class="text-xl font-bold text-[#1f3057]">
                                    Siswa Berhenti
                                </h3>

                                <p class="mt-3 text-sm leading-7 text-slate-600">
                                    Lihat data siswa yang berstatus berhenti
                                    dan kelola proses pengaktifan kembali
                                    beserta riwayat kelasnya.
                                </p>
                            </div>

                            <span class="mt-auto flex w-full items-center justify-between rounded-xl bg-amber-600 px-5 py-4 text-sm font-bold text-white transition duration-200 group-hover:bg-amber-700">
                                <span>Buka Data Siswa Berhenti</span>
                                <span class="text-lg transition-transform duration-200 group-hover:translate-x-1" aria-hidden="true">→</span>
                            </span>
                        </a>

                    </div>

                    {{-- INFORMASI --}}
                    <div class="mt-8 flex gap-3 rounded-xl border border-blue-100 bg-blue-50/70 p-5">
                        <div class="mt-0.5 shrink-0 text-blue-700">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-5 w-5"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="2">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M13 16h-1v-4h-1m1-4h.01M12 22a10 10 0 110-20 10 10 0 010 20z"/>
                            </svg>
                        </div>

                        <div>
                            <h4 class="text-sm font-bold text-[#1f3057]">
                                Informasi Pengelolaan Data
                            </h4>

                            <p class="mt-1 text-sm leading-6 text-slate-600">
                                Setiap kategori memiliki pengelolaan data dan riwayat
                                akademik masing-masing. Pastikan memilih kategori yang
                                sesuai dengan status siswa.
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>