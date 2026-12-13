{{-- resources/views/admin/students/index.blade.php --}}

<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">
            Kelola Data Murid
        </h2>
    </x-slot>

    <div class="py-8" x-data="{ importOpen: false }">
        <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">

            <div class="rounded-2xl bg-white p-6 shadow-sm sm:p-8">
                <h1 class="text-2xl font-extrabold text-[#1f3057]">
                    Data Murid
                </h1>

                <p class="mt-1 text-sm text-slate-500">
                    Pilih kategori data murid yang ingin dikelola.
                </p>

                @if (session('success'))
                    <div class="mt-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error') || $errors->any())
                    <div class="mt-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        {{ session('error') ?? $errors->first() }}
                    </div>
                @endif

                <div class="mt-8 grid gap-6 md:grid-cols-2 xl:grid-cols-3">

                    {{-- SISWA AKTIF --}}
                    <a href="{{ route('admin.students.active') }}"
                       class="group rounded-2xl border-2 border-blue-100 bg-blue-50/50 p-7 transition hover:border-blue-400 hover:bg-blue-50">

                        <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-blue-700 text-white">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-7 w-7" fill="none"
                                 viewBox="0 0 24 24" stroke="currentColor"
                                 stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round"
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

                        <span class="mt-6 inline-flex items-center gap-2 text-sm font-bold text-blue-700">
                            Buka Data Siswa
                            <span aria-hidden="true">→</span>
                        </span>
                    </a>

                    {{-- DATA ALUMNI --}}
                    <a href="{{ route('admin.students.alumni') }}"
                       class="group rounded-2xl border-2 border-slate-200 bg-slate-50 p-7 transition hover:border-slate-400 hover:bg-slate-100">

                        <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-[#1f3057] text-white">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-7 w-7" fill="none"
                                 viewBox="0 0 24 24" stroke="currentColor"
                                 stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round"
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

                        <span class="mt-6 inline-flex items-center gap-2 text-sm font-bold text-[#1f3057]">
                            Buka Data Alumni
                            <span aria-hidden="true">→</span>
                        </span>
                    </a>

                    {{-- SISWA BERHENTI --}}
                    <a href="{{ route('admin.students.stopped') }}"
                        class="group rounded-2xl border-2 border-amber-200 bg-amber-50/50 p-7 transition hover:border-amber-400 hover:bg-amber-50">

                        <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-amber-600 text-white">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="h-7 w-7" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 9v4m0 4h.01M10.3 3.86L1.82 18a2 2 0 001.7 3h16.96a2 2 0 001.7-3L13.7 3.86a2 2 0 00-3.4 0z"/>
                            </svg>
                        </div>

                        <h3 class="mt-5 text-xl font-bold text-[#1f3057]">
                            Siswa Berhenti
                        </h3>

                        <p class="mt-2 text-sm leading-relaxed text-slate-600">
                            Lihat data siswa yang berstatus berhenti dan kelola proses
                            pengaktifan kembali beserta riwayat kelasnya.
                        </p>

                        <span class="mt-6 inline-flex items-center gap-2 text-sm font-bold text-amber-700">
                            Buka Data Siswa Berhenti
                            <span aria-hidden="true">→</span>
                        </span>
                    </a>

                </div>

                {{-- TOMBOL PENGELOLAAN --}}
                <div class="mt-8 flex flex-wrap gap-3 border-t border-slate-200 pt-6">
                    <a href="{{ route('admin.students.create') }}"
                       class="rounded-lg bg-green-700 px-5 py-3 text-sm font-semibold text-white hover:bg-green-800">
                        + Tambah Murid
                    </a>

                    <button type="button"
                            @click="importOpen = true"
                            class="rounded-lg bg-[#234a7d] px-5 py-3 text-sm font-semibold text-white hover:bg-[#1c3c66]">
                        Import Excel
                    </button>

                    <a href="{{ route('admin.students.export') }}"
                       class="rounded-lg border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                        Export Excel
                    </a>
                </div>
            </div>
        </div>

        {{-- MODAL IMPORT --}}
        <div x-show="importOpen" x-cloak x-transition.opacity
             class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4"
             @keydown.escape.window="importOpen = false">

            <div @click.outside="importOpen = false"
                 class="w-full max-w-2xl overflow-hidden rounded-2xl bg-white shadow-xl">

                <div class="bg-[#1f3258] px-6 py-4 text-white">
                    <h3 class="font-semibold">Import Data Murid</h3>
                    <p class="mt-1 text-xs text-slate-200">
                        Tambahkan banyak data murid menggunakan file Excel.
                    </p>
                </div>

                <form method="POST"
                      action="{{ route('admin.students.import') }}"
                      enctype="multipart/form-data"
                      class="space-y-5 p-6">
                    @csrf

                    <div>
                        <p class="text-sm font-semibold text-slate-800">
                            Gunakan template yang telah disediakan.
                        </p>

                        <a href="{{ route('admin.students.template') }}"
                           class="mt-2 inline-block text-sm font-semibold text-blue-700 hover:underline">
                            Download Template Excel
                        </a>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-800">
                            Kelas Tujuan
                        </label>

                        <select name="class_id" required
                                class="mt-1.5 block w-full rounded-lg border-slate-300 text-sm">
                            <option value="">-- Pilih Kelas --</option>
                            @foreach ($classes as $class)
                                <option value="{{ $class->id }}">
                                    {{ $class->class_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-800">
                            File Data Murid
                        </label>

                        <input type="file" name="file"
                               accept=".xlsx,.xls,.csv" required
                               class="mt-1.5 block w-full rounded-lg border border-slate-300 text-sm">
                    </div>

                    <div class="rounded-lg border border-blue-100 bg-blue-50 p-4 text-xs text-slate-700">
                        <p class="font-semibold text-[#1f3057]">
                            Petunjuk:
                        </p>
                        <ul class="mt-2 list-disc space-y-1 pl-5">
                            <li>NIS wajib diisi dan tidak boleh duplikat.</li>
                            <li>Nama murid wajib diisi.</li>
                            <li>Jenis kelamin diisi L atau P.</li>
                            <li>Tanggal lahir menggunakan format YYYY-MM-DD.</li>
                            <li>Alamat boleh dikosongkan.</li>
                            <li>Status saat import otomatis menjadi Aktif.</li>
                        </ul>
                    </div>

                    <div class="flex justify-end gap-3">
                        <button type="button"
                                @click="importOpen = false"
                                class="rounded-lg bg-slate-100 px-5 py-2.5 text-sm font-semibold text-slate-700">
                            Batal
                        </button>

                        <button type="submit"
                                class="rounded-lg bg-[#234a7d] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#1c3c66]">
                            Import Data Murid
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>