{{-- resources/views/admin/students/active.blade.php --}}

<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">
            Data Siswa Aktif
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8"
             x-data="{ importOpen: false }">

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                {{-- HEADER HALAMAN --}}
                <div class="relative overflow-hidden bg-[#1f3057] px-6 py-8 sm:px-9 sm:py-9">
                    <div class="relative z-10 flex flex-wrap items-center justify-between gap-5">
                        <div class="max-w-2xl">
                            <span class="inline-flex rounded-full border border-white/20 bg-white/10 px-3 py-1 text-xs font-semibold tracking-wide text-blue-100">
                                ADMINISTRASI SEKOLAH
                            </span>

                            <h1 class="mt-4 text-2xl font-extrabold text-white sm:text-3xl">
                                Siswa Aktif
                            </h1>

                            <p class="mt-3 text-sm leading-7 text-slate-200 sm:text-base">
                                Kelola data siswa yang masih terdaftar sebagai peserta didik aktif.
                                Pilih tahun angkatan untuk melihat daftar siswa berdasarkan tahun ajaran.
                            </p>
                        </div>

                        <a href="{{ route('admin.students.index') }}"
                           class="inline-flex shrink-0 items-center gap-2 rounded-xl border border-white/30 bg-white/10 px-5 py-3 text-sm font-bold text-white transition hover:bg-white/20 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-[#1f3057]">
                            <span aria-hidden="true">←</span>
                            Kembali
                        </a>
                    </div>

                    {{-- DEKORASI --}}
                    <div class="pointer-events-none absolute -right-12 -top-24 h-64 w-64 rounded-full border-[30px] border-white/5"></div>
                    <div class="pointer-events-none absolute -bottom-32 right-32 h-56 w-56 rounded-full border-[25px] border-white/5"></div>
                </div>

                <div class="p-6 sm:p-8">

                    {{-- NOTIFIKASI --}}
                    @if (session('success'))
                        <div class="mb-6 flex items-start gap-3 rounded-xl border border-green-200 bg-green-50 p-4 text-sm font-medium text-green-800">
                            <span class="text-lg">✓</span>
                            <p>{{ session('success') }}</p>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="mb-6 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 p-4 text-sm font-medium text-red-700">
                            <span class="text-lg">!</span>
                            <p>{{ session('error') }}</p>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-5 text-sm text-red-700">
                            <p class="mb-2 font-bold">Import belum berhasil:</p>
                            <ul class="list-inside list-disc space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- PENGELOLAAN DATA --}}
                    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                        <div>
                            <h2 class="text-lg font-bold text-[#1f3057]">
                                Pengelolaan Data Siswa
                            </h2>
                            <p class="mt-1 text-sm leading-6 text-slate-500">
                                Tambahkan data siswa baru atau gunakan fitur Excel untuk mengelola data.
                            </p>
                        </div>
                    </div>

                    {{-- TOMBOL PENGELOLAAN --}}
                    <div class="mt-5 grid gap-3 sm:grid-cols-2 xl:grid-cols-4">

                        <a href="{{ route('admin.students.create') }}"
                           class="inline-flex min-h-[52px] items-center justify-center gap-2 rounded-xl bg-blue-700 px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                            <span class="text-lg">+</span>
                            Tambah Murid
                        </a>

                        <button type="button"
                                @click="importOpen = true"
                                class="inline-flex min-h-[52px] items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-5 w-5"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="2">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M12 16V4m0 0L7 9m5-5l5 5M4 16v3a1 1 0 001 1h14a1 1 0 001-1v-3"/>
                            </svg>
                            Import Excel
                        </button>

                        <a href="{{ route('admin.students.template') }}"
                           class="inline-flex min-h-[52px] items-center justify-center gap-2 rounded-xl border border-blue-200 bg-blue-50 px-5 py-3 text-sm font-bold text-blue-800 transition hover:bg-blue-100 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-5 w-5"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="1.8">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M12 3v12m0 0l-4-4m4 4l4-4M5 17v3h14v-3"/>
                            </svg>
                            Unduh Template
                        </a>

                        <a href="{{ route('admin.students.export') }}"
                           class="inline-flex min-h-[52px] items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-5 py-3 text-sm font-bold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-400 focus:ring-offset-2">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-5 w-5"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="1.8">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M12 16V4m0 0l-5 5m5-5l5 5M4 16v4h16v-4"/>
                            </svg>
                            Export Excel
                        </a>

                    </div>

                    {{-- INFORMASI IMPORT --}}
                    <div class="mt-6 flex items-start gap-3 rounded-xl border border-blue-100 bg-blue-50/70 p-5">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-blue-100 text-blue-700">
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
                            <h3 class="text-sm font-bold text-[#1f3057]">
                                Informasi Import Data
                            </h3>
                            <p class="mt-1 text-sm leading-6 text-slate-600">
                                Import digunakan untuk menambahkan data siswa ke kelas tujuan.
                                Data yang berhasil diimpor akan memiliki status
                                <strong class="text-green-700">Aktif</strong>.
                                Pastikan menggunakan format kolom sesuai template yang tersedia.
                            </p>
                        </div>
                    </div>

                    {{-- DAFTAR ANGKATAN --}}
                    <div class="mt-10 border-t border-slate-200 pt-8">

                        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                            <div>
                                <h2 class="text-xl font-extrabold text-[#1f3057]">
                                    Daftar Tahun Angkatan
                                </h2>
                                <p class="mt-1 text-sm leading-6 text-slate-500">
                                    Pilih salah satu angkatan untuk melihat daftar siswa.
                                </p>
                            </div>

                            <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                                Data Siswa Aktif
                            </span>
                        </div>

                        {{-- CARD ANGKATAN --}}
                        <div class="mt-6 grid items-stretch gap-5 sm:grid-cols-2 lg:grid-cols-3">

                            @forelse ($years as $year)
                                <a href="{{ route('admin.students.active.year', ['year' => str_replace('/', '-', $year)]) }}"
                                   class="group flex min-h-[235px] flex-col rounded-2xl border border-blue-200 bg-white p-6 shadow-sm transition duration-200 hover:-translate-y-1 hover:border-blue-400 hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">

                                    <div class="flex items-center justify-between">
                                        <div class="flex h-13 w-13 items-center justify-center rounded-xl bg-blue-700 p-3 text-white shadow-sm transition duration-200 group-hover:scale-105">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                 class="h-7 w-7"
                                                 fill="none"
                                                 viewBox="0 0 24 24"
                                                 stroke="currentColor"
                                                 stroke-width="1.8">
                                                <path stroke-linecap="round"
                                                      stroke-linejoin="round"
                                                      d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/>
                                            </svg>
                                        </div>

                                        <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-bold text-blue-700">
                                            Aktif
                                        </span>
                                    </div>

                                    <div class="mt-5">
                                        <h3 class="text-xl font-extrabold text-[#1f3057]">
                                            Angkatan {{ $year }}
                                        </h3>

                                        <p class="mt-2 text-sm leading-6 text-slate-500">
                                            Lihat daftar siswa pada tahun ajaran {{ $year }}.
                                        </p>
                                    </div>

                                    <div class="mt-auto flex items-center justify-between border-t border-slate-100 pt-5 text-sm font-bold text-blue-700">
                                        <span>Lihat Daftar Siswa</span>
                                        <span class="text-lg transition-transform duration-200 group-hover:translate-x-1" aria-hidden="true">→</span>
                                    </div>
                                </a>
                            @empty
                                <div class="col-span-full rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50 px-6 py-12 text-center">
                                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                             class="h-7 w-7"
                                             fill="none"
                                             viewBox="0 0 24 24"
                                             stroke="currentColor"
                                             stroke-width="1.8">
                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1-1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/>
                                        </svg>
                                    </div>

                                    <h3 class="mt-4 font-bold text-slate-700">
                                        Belum Ada Data Siswa Aktif
                                    </h3>

                                    <p class="mt-2 text-sm leading-6 text-slate-500">
                                        Angkatan akan muncul setelah riwayat kelas siswa tersedia.
                                    </p>
                                </div>
                            @endforelse

                        </div>
                    </div>
                </div>
            </div>

            {{-- MODAL IMPORT --}}
            <div x-show="importOpen"
                 x-cloak
                 x-transition.opacity
                 class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-slate-950/60 p-4 backdrop-blur-sm"
                 @keydown.escape.window="importOpen = false"
                 @click.self="importOpen = false">

                <div x-show="importOpen"
                     x-transition
                     class="my-auto w-full max-w-xl overflow-hidden rounded-2xl bg-white shadow-2xl"
                     @click.stop>

                    {{-- HEADER MODAL --}}
                    <div class="flex items-start justify-between gap-4 bg-[#1f3057] px-6 py-5 sm:px-7">
                        <div>
                            <h3 class="text-xl font-extrabold text-white">
                                Import Data Siswa
                            </h3>
                            <p class="mt-1 text-sm leading-6 text-slate-200">
                                Unggah file untuk menambahkan siswa ke kelas tujuan.
                            </p>
                        </div>

                        <button type="button"
                                @click="importOpen = false"
                                aria-label="Tutup modal"
                                class="rounded-lg p-2 text-2xl leading-none text-white/80 transition hover:bg-white/10 hover:text-white">
                            &times;
                        </button>
                    </div>

                    <form action="{{ route('admin.students.import') }}"
                          method="POST"
                          enctype="multipart/form-data"
                          class="space-y-5 p-6 sm:p-7">
                        @csrf

                        <div>
                            <label for="class_id"
                                   class="mb-2 block text-sm font-bold text-slate-700">
                                Kelas Tujuan
                            </label>

                            <select name="class_id"
                                    id="class_id"
                                    required
                                    class="w-full rounded-xl border-slate-300 px-4 py-3 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">-- Pilih Kelas --</option>
                                @foreach ($classes as $class)
                                    <option value="{{ $class->id }}"
                                        {{ old('class_id') == $class->id ? 'selected' : '' }}>
                                        {{ $class->class_name }} - Kelas {{ $class->grade }}
                                        ({{ $class->academic_year }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="file"
                                   class="mb-2 block text-sm font-bold text-slate-700">
                                Pilih File Excel
                            </label>

                            <input type="file"
                                   name="file"
                                   id="file"
                                   accept=".xlsx,.csv,.txt"
                                   required
                                   class="block w-full rounded-xl border border-slate-300 p-3 text-sm text-slate-700 file:mr-4 file:rounded-lg file:border-0 file:bg-blue-50 file:px-4 file:py-2 file:font-semibold file:text-blue-700 hover:file:bg-blue-100">

                            <p class="mt-2 text-xs leading-5 text-slate-500">
                                Format yang didukung: XLSX, CSV, atau TXT. Maksimal 5 MB.
                            </p>
                        </div>

                        {{-- PERINGATAN --}}
                        <div class="rounded-xl border border-amber-200 bg-amber-50 p-4">
                            <div class="flex items-center gap-2 text-sm font-bold text-amber-900">
                                <span>!</span>
                                Perhatikan sebelum mengimpor
                            </div>

                            <ul class="mt-3 list-inside list-disc space-y-2 text-sm leading-6 text-amber-900/90">
                                <li>Gunakan format kolom sesuai template.</li>
                                <li>Pastikan NIS setiap siswa benar dan tidak duplikat.</li>
                                <li>Pilih kelas tujuan dengan teliti.</li>
                                <li>Siswa yang berhasil diimpor akan berstatus Aktif.</li>
                            </ul>
                        </div>

                        {{-- TOMBOL MODAL --}}
                        <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">

                            <button type="button"
                                    @click="importOpen = false"
                                    class="rounded-xl border border-slate-300 px-5 py-3 text-sm font-bold text-slate-700 transition hover:bg-slate-50">
                                Batal
                            </button>

                            <a href="{{ route('admin.students.template') }}"
                               class="rounded-xl border border-blue-200 bg-blue-50 px-5 py-3 text-center text-sm font-bold text-blue-700 transition hover:bg-blue-100">
                                Unduh Template
                            </a>

                            <button type="submit"
                                    class="rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-emerald-700">
                                Import Sekarang
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>