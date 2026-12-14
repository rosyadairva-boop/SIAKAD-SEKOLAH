{{-- resources/views/admin/students/active.blade.php --}}

<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">
            Data Siswa Aktif
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8"
             x-data="{ importOpen: false }">

            <div class="rounded-2xl bg-white p-6 shadow-sm sm:p-8">

                {{-- NOTIFIKASI --}}
                @if (session('success'))
                    <div class="mb-6 rounded-lg border border-green-200 bg-green-50 p-4 text-sm font-medium text-green-700">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4 text-sm font-medium text-red-700">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                        <p class="mb-2 font-bold">Import belum berhasil:</p>
                        <ul class="list-inside list-disc space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- JUDUL DAN NAVIGASI --}}
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <h1 class="text-2xl font-extrabold text-[#1f3057]">
                            Siswa Aktif
                        </h1>
                        <p class="mt-1 text-sm text-slate-500">
                            Kelola data siswa aktif atau pilih tahun angkatan untuk melihat daftar siswa.
                        </p>
                    </div>

                    <a href="{{ route('admin.students.index') }}"
                       class="rounded-lg border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                        ← Kembali
                    </a>
                </div>

                {{-- TOMBOL PENGELOLAAN --}}
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('admin.students.create') }}"
                       class="inline-flex items-center rounded-lg bg-blue-700 px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-blue-800">
                        + Tambah Murid
                    </a>

                    <button type="button"
                            @click="importOpen = true"
                            class="inline-flex items-center rounded-lg bg-emerald-600 px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-emerald-700">
                        Import Excel
                    </button>

                    <a href="{{ route('admin.students.template') }}"
                       class="inline-flex items-center rounded-lg border border-blue-300 bg-blue-50 px-5 py-3 text-sm font-bold text-blue-800 transition hover:bg-blue-100">
                        Unduh Template
                    </a>

                    <a href="{{ route('admin.students.export') }}"
                       class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-5 py-3 text-sm font-bold text-slate-700 transition hover:bg-slate-50">
                        Export Excel
                    </a>
                </div>

                {{-- KETERANGAN --}}
                <div class="mt-5 rounded-xl border border-blue-100 bg-blue-50 p-4">
                    <p class="text-sm leading-relaxed text-blue-900">
                        <strong>Informasi:</strong>
                        Import digunakan untuk menambahkan data siswa ke kelas tujuan.
                        Data yang berhasil diimpor akan memiliki status Aktif.
                    </p>
                </div>

                {{-- DAFTAR ANGKATAN --}}
                <div class="mt-8">
                    <h2 class="text-lg font-bold text-[#1f3057]">
                        Daftar Tahun Angkatan
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Pilih tahun angkatan untuk melihat daftar siswa.
                    </p>
                </div>

                <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @forelse ($years as $year)
                        <a href="{{ route('admin.students.active.year', ['year' => str_replace('/', '-', $year)]) }}"
                           class="rounded-xl border-2 border-blue-100 bg-blue-50/50 p-6 transition hover:border-blue-400 hover:bg-blue-50">

                            <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-blue-700 text-white">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="h-6 w-6"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor"
                                     stroke-width="1.8">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/>
                                </svg>
                            </div>

                            <h3 class="mt-4 text-xl font-bold text-[#1f3057]">
                                Angkatan {{ $year }}
                            </h3>

                            <p class="mt-2 text-sm text-slate-600">
                                Lihat daftar siswa pada tahun ajaran {{ $year }}.
                            </p>

                            <span class="mt-5 inline-block text-sm font-bold text-blue-700">
                                Lihat Siswa →
                            </span>
                        </a>
                    @empty
                        <div class="col-span-full rounded-xl border border-dashed border-slate-300 p-10 text-center">
                            <p class="font-semibold text-slate-700">
                                Belum ada data siswa aktif.
                            </p>
                            <p class="mt-1 text-sm text-slate-500">
                                Angkatan akan muncul setelah riwayat kelas siswa tersedia.
                            </p>
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- MODAL IMPORT --}}
            <div x-show="importOpen"
                 x-cloak
                 class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-black/50 p-4"
                 @keydown.escape.window="importOpen = false"
                 @click.self="importOpen = false">

                <div class="w-full max-w-xl rounded-2xl bg-white p-6 shadow-xl sm:p-8"
                     @click.stop>

                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h3 class="text-xl font-extrabold text-[#1f3057]">
                                Import Data Siswa
                            </h3>
                            <p class="mt-1 text-sm text-slate-500">
                                Unggah file untuk menambahkan siswa ke kelas tujuan.
                            </p>
                        </div>

                        <button type="button"
                                @click="importOpen = false"
                                class="rounded-lg px-3 py-1 text-2xl font-bold text-slate-500 hover:bg-slate-100">
                            &times;
                        </button>
                    </div>

                    <form action="{{ route('admin.students.import') }}"
                          method="POST"
                          enctype="multipart/form-data"
                          class="mt-6 space-y-5">
                        @csrf

                        <div>
                            <label for="class_id"
                                   class="mb-2 block text-sm font-bold text-slate-700">
                                Kelas Tujuan
                            </label>

                            <select name="class_id"
                                    id="class_id"
                                    required
                                    class="w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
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
                                Pilih File
                            </label>

                            <input type="file"
                                   name="file"
                                   id="file"
                                   accept=".xlsx,.csv,.txt"
                                   required
                                   class="block w-full rounded-lg border border-slate-300 p-3 text-sm text-slate-700 file:mr-4 file:rounded-md file:border-0 file:bg-blue-50 file:px-4 file:py-2 file:font-semibold file:text-blue-700 hover:file:bg-blue-100">
                            <p class="mt-2 text-xs text-slate-500">
                                Format yang didukung: XLSX, CSV, atau TXT. Maksimal 5 MB.
                            </p>
                        </div>

                        <div class="rounded-lg border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">
                            <p class="font-bold">Perhatikan sebelum mengimpor:</p>
                            <ul class="mt-2 list-inside list-disc space-y-1">
                                <li>Gunakan format kolom sesuai template.</li>
                                <li>Pastikan NIS setiap siswa benar dan tidak duplikat.</li>
                                <li>Pilih kelas tujuan dengan teliti.</li>
                                <li>Siswa yang berhasil diimpor akan berstatus Aktif.</li>
                            </ul>
                        </div>

                        <div class="flex flex-wrap justify-end gap-3 pt-2">
                            <a href="{{ route('admin.students.template') }}"
                               class="rounded-lg border border-blue-300 px-4 py-2.5 text-sm font-bold text-blue-700 hover:bg-blue-50">
                                Unduh Template
                            </a>

                            <button type="button"
                                    @click="importOpen = false"
                                    class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-50">
                                Batal
                            </button>

                            <button type="submit"
                                    class="rounded-lg bg-emerald-600 px-5 py-2.5 text-sm font-bold text-white hover:bg-emerald-700">
                                Import Sekarang
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>