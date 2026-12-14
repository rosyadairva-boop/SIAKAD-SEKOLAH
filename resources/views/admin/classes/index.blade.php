@php
    $rt = fn (string $nama, $param = []) =>
        \Illuminate\Support\Facades\Route::has($nama)
            ? route($nama, $param)
            : '#';

    $rExport = $rt('admin.classes.export');
    $rImport = $rt('admin.classes.import');

    $rTemplate = $rt('admin.classes.template') !== '#'
        ? $rt('admin.classes.template')
        : $rExport;
@endphp

<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-bold text-xl text-[#1E325C] leading-tight">
                Data Kelas
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Kelola informasi dan daftar kelas dalam sistem akademik.
            </p>
        </div>
    </x-slot>

    <div class="py-8 bg-gray-50 min-h-screen"
         x-data="{ importOpen: false }">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- HEADER HALAMAN --}}
            <div class="bg-gradient-to-r from-[#1E325C] to-[#304D7D]
                        rounded-2xl shadow-lg p-6 sm:p-8 mb-7">

                <div class="flex flex-col sm:flex-row sm:items-center
                            sm:justify-between gap-5">

                    <div class="flex items-center gap-4">
                        <div class="w-16 h-16 rounded-2xl bg-white/15
                                    border border-white/20 flex items-center
                                    justify-center text-white text-3xl">
                            <span>▤</span>
                        </div>

                        <div>
                            <p class="text-blue-100 text-sm font-medium">
                                PENGELOLAAN AKADEMIK
                            </p>

                            <h1 class="text-2xl sm:text-3xl font-bold text-white mt-1">
                                Data Kelas
                            </h1>

                            <p class="text-blue-100 text-sm mt-2">
                                Informasi kelas dan wali kelas.
                            </p>
                        </div>
                    </div>

                    <a href="{{ route('admin.classes.create') }}"
                       class="inline-flex justify-center items-center gap-2
                              px-6 py-3 rounded-xl bg-white text-[#1E325C]
                              hover:bg-blue-50 font-bold text-sm
                              shadow-sm transition">
                        <span class="text-lg">+</span>
                        Tambah Kelas
                    </a>
                </div>
            </div>

            {{-- NOTIFIKASI --}}
            @if (session('success'))
                <div class="mb-6 rounded-xl border border-green-200
                            bg-green-50 px-5 py-4 text-sm text-green-700">
                    <span class="font-bold">Berhasil!</span>
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error') || $errors->any())
                <div class="mb-6 rounded-xl border border-red-200
                            bg-red-50 px-5 py-4 text-sm text-red-700">
                    <span class="font-bold">Terjadi kesalahan!</span>
                    {{ session('error') ?? $errors->first() }}
                </div>
            @endif

            {{-- KARTU TABEL --}}
            <div class="bg-white rounded-2xl shadow-sm
                        border border-gray-200 overflow-hidden">

                {{-- JUDUL DAN PENCARIAN --}}
                <div class="p-6 sm:p-7 border-b border-gray-200">

                    <div class="flex flex-col lg:flex-row
                                lg:items-center lg:justify-between gap-5">

                        <div>
                            <h2 class="text-lg font-bold text-[#1E325C]">
                                Daftar Kelas
                            </h2>

                            <p class="text-sm text-gray-500 mt-1">
                                Cari dan lihat informasi kelas yang terdaftar.
                            </p>
                        </div>

                        <form action="{{ route('admin.classes.index') }}"
                              method="GET"
                              class="flex flex-col sm:flex-row gap-3">

                            <input
                                type="text"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Cari nama kelas atau wali kelas..."
                                class="w-full sm:w-80 rounded-xl border-gray-300
                                       focus:border-[#315B96] focus:ring
                                       focus:ring-blue-100 text-sm py-3 px-4"
                            >

                            <div class="flex gap-2">
                                <button type="submit"
                                        class="flex-1 sm:flex-none px-5 py-3
                                               rounded-xl bg-[#1E325C]
                                               hover:bg-[#304D7D] text-white
                                               text-sm font-bold transition">
                                    Cari
                                </button>

                                @if (request('search'))
                                    <a href="{{ route('admin.classes.index') }}"
                                       class="inline-flex items-center justify-center
                                              px-5 py-3 rounded-xl bg-gray-100
                                              hover:bg-gray-200 text-gray-700
                                              text-sm font-semibold transition">
                                        Reset
                                    </a>
                                @endif
                            </div>
                        </form>
                    </div>
                </div>

                {{-- TABEL DATA KELAS --}}
                <div class="overflow-x-auto">

                    <table class="min-w-full text-sm">

                        <thead class="bg-[#F1F5FB]">
                            <tr>
                                <th class="px-6 py-4 text-left font-bold
                                           text-[#1E325C] w-16">
                                    No.
                                </th>

                                <th class="px-6 py-4 text-left font-bold
                                           text-[#1E325C]">
                                    Nama Kelas
                                </th>

                                <th class="px-6 py-4 text-left font-bold
                                           text-[#1E325C]">
                                    Wali Kelas
                                </th>

                                <th class="px-6 py-4 text-left font-bold
                                           text-[#1E325C]">
                                    Keterangan
                                </th>

                                <th class="px-6 py-4 text-center font-bold
                                           text-[#1E325C] w-44">
                                    Aksi
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100 bg-white">

                            @forelse ($classes as $class)

                                @php
                                    $tingkat = trim((string) ($class->grade ?? ''));
                                    $namaRuang = trim((string) ($class->class_name ?? $class->name ?? ''));

                                    $namaKelas = $tingkat !== ''
                                        ? $tingkat . ' - ' . ($namaRuang !== '' ? $namaRuang : '-')
                                        : ($namaRuang !== '' ? $namaRuang : '-');

                                    $detailUrl = \Illuminate\Support\Facades\Route::has('admin.classes.show')
                                        ? route('admin.classes.show', $class->id)
                                        : null;
                                @endphp

                                <tr class="hover:bg-blue-50/50 transition">

                                    {{-- NOMOR --}}
                                    <td class="px-6 py-5 text-gray-500">
                                        {{ $loop->iteration }}
                                    </td>

                                    {{-- NAMA KELAS --}}
                                    <td class="px-6 py-5">
                                        <span class="inline-flex items-center
                                                     px-3 py-1.5 rounded-lg
                                                     bg-blue-50 text-[#1E325C]
                                                     font-bold text-sm">
                                            {{ $namaKelas }}
                                        </span>
                                    </td>

                                    {{-- WALI KELAS --}}
                                    <td class="px-6 py-5">
                                        <span class="font-semibold text-gray-800">
                                            {{ $class->homeroomTeacher->name
                                                ?? $class->teacher_name
                                                ?? '-' }}
                                        </span>
                                    </td>

                                    {{-- KETERANGAN --}}
                                    <td class="px-6 py-5 text-gray-600">
                                        {{ $class->description ?: '-' }}
                                    </td>

                                    {{-- AKSI --}}
                                    <td class="px-6 py-5 text-center">

                                        @if ($detailUrl)
                                            <a href="{{ $detailUrl }}"
                                                class="inline-flex items-center justify-center gap-2 whitespace-nowrap
                                                    rounded-lg bg-[#234a7d] px-5 py-2.5
                                                    text-sm font-semibold text-white
                                                    shadow-sm transition duration-200
                                                    hover:bg-[#1c3c66] hover:shadow-md">

                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                    class="h-5 w-5 shrink-0"
                                                    viewBox="0 0 24 24"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    stroke-width="2"
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path d="M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7z"/>
                                                    <circle cx="12" cy="12" r="3"/>
                                                </svg>

                                                <span class="whitespace-nowrap">Lihat Detail</span>
                                            </a>
                                        @else
                                            <span class="text-xs text-gray-400">
                                                Detail belum tersedia
                                            </span>
                                        @endif

                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="5" class="px-6 py-14 text-center">

                                        <div class="flex flex-col items-center">

                                            <div class="w-16 h-16 rounded-full
                                                        bg-gray-100 flex items-center
                                                        justify-center text-3xl">
                                                📚
                                            </div>

                                            <h3 class="mt-4 text-base
                                                       font-bold text-gray-700">
                                                Belum Ada Data Kelas
                                            </h3>

                                            <p class="mt-1 text-sm text-gray-500">
                                                Data kelas yang tersedia akan
                                                ditampilkan di sini.
                                            </p>

                                            <a href="{{ route('admin.classes.create') }}"
                                               class="mt-5 inline-flex items-center
                                                      px-5 py-2.5 rounded-xl
                                                      bg-[#1E325C] text-white
                                                      hover:bg-[#304D7D]
                                                      text-sm font-bold transition">
                                                + Tambah Kelas
                                            </a>

                                        </div>
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>
                    </table>
                </div>

                {{-- IMPORT DAN EXPORT --}}
                <div class="px-6 py-5 sm:px-7 border-t border-gray-200
                            bg-gray-50/70">

                    <div class="flex flex-col sm:flex-row
                                sm:items-center sm:justify-between gap-4">

                        <div>
                            <h3 class="text-sm font-bold text-[#1E325C]">
                                Pengelolaan Data Kelas
                            </h3>

                            <p class="text-xs text-gray-500 mt-1">
                                Import data dari Excel atau unduh data kelas.
                            </p>
                        </div>

                        <div class="flex flex-col sm:flex-row gap-3">

                            {{-- EXPORT --}}
                            <a href="{{ $rExport }}"
                               class="inline-flex items-center justify-center
                                      gap-2 px-5 py-3 rounded-xl bg-white
                                      border border-gray-200 shadow-sm
                                      hover:bg-gray-100 text-gray-700
                                      text-sm font-bold transition">

                                <svg class="w-5 h-5" viewBox="0 0 24 24"
                                     fill="none">
                                    <path d="M4 14v4a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-4"
                                          stroke="currentColor" stroke-width="2"
                                          stroke-linecap="round"/>
                                    <path d="M12 4v10m0 0-3.5-3.5M12 14l3.5-3.5"
                                          stroke="currentColor" stroke-width="2"
                                          stroke-linecap="round"
                                          stroke-linejoin="round"/>
                                </svg>

                                Export Excel
                            </a>

                            {{-- IMPORT --}}
                            <button type="button"
                                    @click="importOpen = true"
                                    class="inline-flex items-center justify-center
                                           gap-2 px-5 py-3 rounded-xl
                                           bg-[#1E325C] hover:bg-[#304D7D]
                                           text-white text-sm font-bold
                                           shadow-sm transition">

                                <svg class="w-5 h-5" viewBox="0 0 24 24"
                                     fill="none">
                                    <path d="M4 14v4a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-4"
                                          stroke="currentColor" stroke-width="2"
                                          stroke-linecap="round"/>
                                    <path d="M12 14V4m0 0-3.5 3.5M12 4l3.5 3.5"
                                          stroke="currentColor" stroke-width="2"
                                          stroke-linecap="round"
                                          stroke-linejoin="round"/>
                                </svg>

                                Import Excel
                            </button>

                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- MODAL IMPORT --}}
        <div x-show="importOpen"
             x-cloak
             x-transition.opacity
             class="fixed inset-0 z-50 flex items-center justify-center
                    bg-slate-900/60 p-4"
             @keydown.escape.window="importOpen = false">

            <div @click.outside="importOpen = false"
                 x-transition
                 class="w-full max-w-2xl overflow-hidden
                        rounded-2xl bg-white shadow-2xl">

                {{-- HEADER MODAL --}}
                <div class="bg-gradient-to-r from-[#1E325C] to-[#304D7D]
                            px-6 py-5 text-white">

                    <h3 class="text-lg font-bold">
                        Import Data Kelas
                    </h3>

                    <p class="mt-1 text-sm text-blue-100">
                        Tambahkan banyak data kelas sekaligus menggunakan file Excel.
                    </p>
                </div>

                <form method="POST"
                      action="{{ $rImport }}"
                      enctype="multipart/form-data"
                      class="space-y-6 p-6">

                    @csrf

                    {{-- TEMPLATE --}}
                    <div class="flex flex-col sm:flex-row
                                sm:items-center sm:justify-between gap-4">

                        <div>
                            <p class="text-sm font-bold text-gray-800">
                                Gunakan template yang telah disediakan.
                            </p>

                            <p class="mt-1 text-xs text-gray-500">
                                Format XLSX, XLS, atau CSV. Maksimal 5 MB.
                            </p>
                        </div>

                        <a href="{{ $rTemplate }}"
                           class="inline-flex items-center justify-center
                                  px-4 py-2.5 rounded-xl border
                                  border-blue-200 bg-blue-50
                                  text-[#1E325C] text-sm font-bold
                                  hover:bg-blue-100 transition whitespace-nowrap">
                            Download Template
                        </a>
                    </div>

                    {{-- FILE --}}
                    <div>
                        <label for="file"
                               class="block text-sm font-bold text-gray-700 mb-2">
                            Pilih File Data Kelas
                        </label>

                        <input
                            type="file"
                            id="file"
                            name="file"
                            accept=".xlsx,.xls,.csv"
                            required
                            class="block w-full rounded-xl border
                                   border-gray-300 text-sm text-gray-600
                                   file:mr-4 file:py-3 file:px-4
                                   file:rounded-l-xl file:border-0
                                   file:bg-blue-50 file:text-[#1E325C]
                                   file:font-bold hover:file:bg-blue-100"
                        >
                    </div>

                    {{-- PETUNJUK --}}
                    <div class="rounded-xl border border-blue-100
                                bg-blue-50/70 p-5">

                        <h4 class="text-sm font-bold text-[#1E325C]">
                            Petunjuk Pengisian Template
                        </h4>

                        <ul class="mt-3 list-disc space-y-2 pl-5
                                   text-sm text-gray-600">
                            <li>Nama kelas wajib diisi dan tidak boleh duplikat.</li>
                            <li>Kolom wali kelas bersifat opsional.</li>
                            <li>Kolom keterangan bersifat opsional.</li>
                            <li>Pastikan format file sesuai dengan template.</li>
                        </ul>
                    </div>

                    {{-- TOMBOL MODAL --}}
                    <div class="flex flex-col-reverse sm:flex-row
                                justify-end gap-3 pt-4 border-t border-gray-200">

                        <button type="button"
                                @click="importOpen = false"
                                class="px-6 py-3 rounded-xl bg-gray-100
                                       hover:bg-gray-200 text-gray-700
                                       text-sm font-bold transition">
                            Batal
                        </button>

                        <button type="submit"
                                class="px-6 py-3 rounded-xl bg-[#1E325C]
                                       hover:bg-[#304D7D] text-white
                                       text-sm font-bold transition">
                            Import Data Kelas
                        </button>

                    </div>
                </form>
            </div>
        </div>

    </div>
</x-app-layout>