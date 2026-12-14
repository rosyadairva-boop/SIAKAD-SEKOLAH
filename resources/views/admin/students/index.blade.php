{{-- resources/views/admin/students/index.blade.php --}}

<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">
            Kelola Data Murid
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">

            <div class="rounded-2xl bg-white p-6 shadow-sm sm:p-8">

                {{-- JUDUL --}}
                <div>
                    <h1 class="text-2xl font-extrabold text-[#1f3057]">
                        Data Murid
                    </h1>

                    <p class="mt-2 text-sm leading-relaxed text-slate-500">
                        Pilih kategori data murid yang ingin dikelola.
                        Pengelolaan data siswa dapat dilakukan melalui
                        masing-masing kategori.
                    </p>
                </div>

                {{-- NOTIFIKASI --}}
                @if (session('success'))
                    <div class="mt-5 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error') || $errors->any())
                    <div class="mt-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        {{ session('error') ?? $errors->first() }}
                    </div>
                @endif

                {{-- KARTU KATEGORI --}}
                <div class="mt-8 grid gap-6 md:grid-cols-2 xl:grid-cols-3">

                    {{-- SISWA AKTIF --}}
                    <a href="{{ route('admin.students.active') }}"
                       class="group rounded-2xl border-2 border-blue-100 bg-blue-50/50 p-7 transition hover:-translate-y-1 hover:border-blue-400 hover:bg-blue-50 hover:shadow-md">

                        <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-blue-700 text-white">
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

                        <h3 class="mt-5 text-xl font-bold text-[#1f3057]">
                            Siswa Aktif
                        </h3>

                        <p class="mt-2 text-sm leading-relaxed text-slate-600">
                            Lihat dan kelola data siswa yang masih aktif
                            berdasarkan tahun angkatan.
                        </p>

                        <span class="mt-6 inline-flex items-center gap-2 text-sm font-bold text-blue-700 group-hover:gap-3">
                            Buka Data Siswa
                            <span aria-hidden="true">→</span>
                        </span>
                    </a>

                    {{-- DATA ALUMNI --}}
                    <a href="{{ route('admin.students.alumni') }}"
                       class="group rounded-2xl border-2 border-slate-200 bg-slate-50 p-7 transition hover:-translate-y-1 hover:border-slate-400 hover:bg-slate-100 hover:shadow-md">

                        <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-[#1f3057] text-white">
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

                        <h3 class="mt-5 text-xl font-bold text-[#1f3057]">
                            Data Alumni
                        </h3>

                        <p class="mt-2 text-sm leading-relaxed text-slate-600">
                            Lihat data siswa yang telah berstatus alumni
                            beserta riwayat akademiknya.
                        </p>

                        <span class="mt-6 inline-flex items-center gap-2 text-sm font-bold text-[#1f3057] group-hover:gap-3">
                            Buka Data Alumni
                            <span aria-hidden="true">→</span>
                        </span>
                    </a>

                    {{-- SISWA BERHENTI --}}
                    <a href="{{ route('admin.students.stopped') }}"
                       class="group rounded-2xl border-2 border-amber-200 bg-amber-50/50 p-7 transition hover:-translate-y-1 hover:border-amber-400 hover:bg-amber-50 hover:shadow-md">

                        <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-amber-600 text-white">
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

                        <h3 class="mt-5 text-xl font-bold text-[#1f3057]">
                            Siswa Berhenti
                        </h3>

                        <p class="mt-2 text-sm leading-relaxed text-slate-600">
                            Lihat data siswa yang berstatus berhenti
                            dan kelola proses pengaktifan kembali
                            beserta riwayat kelasnya.
                        </p>

                        <span class="mt-6 inline-flex items-center gap-2 text-sm font-bold text-amber-700 group-hover:gap-3">
                            Buka Data Siswa Berhenti
                            <span aria-hidden="true">→</span>
                        </span>
                    </a>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>