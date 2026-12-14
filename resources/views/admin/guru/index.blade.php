<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-[#1f3057]">
            Kelola Data Guru
        </h2>
    </x-slot>

    <div class="py-8" x-data="{ importOpen: false }">
        <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">

            {{-- 1. HERO BANNER (Mengikuti Gaya Data Kelas) --}}
            <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-gradient-to-r from-[#1f3057] to-[#2c4a75] p-6 text-white shadow-sm sm:p-8">
                <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-4 sm:gap-5">
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl border border-white/15 bg-white/10">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-7 w-7 text-white"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="1.8">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M17 20h5v-2a4 4 0 00-5-3.87M9 20H2v-2a4 4 0 015-3.87M16 3.13a4 4 0 010 7.75M8 3.13a4 4 0 000 7.75M12 14a4 4 0 100-8 4 4 0 000 8z"/>
                            </svg>
                        </div>

                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-blue-200">
                                ADMINISTRASI SEKOLAH
                            </p>
                            <h1 class="mt-1 text-2xl font-extrabold tracking-tight sm:text-3xl">
                                Data Akun Guru
                            </h1>
                            <p class="mt-1.5 max-w-2xl text-sm text-blue-100/85">
                                Kelola akun, identitas, dan informasi guru yang terdaftar dalam sistem akademik.
                            </p>
                        </div>
                    </div>

                    <div class="flex shrink-0 flex-wrap items-center gap-3">
                        <a href="{{ route('admin.guru.create') }}"
                           class="inline-flex items-center justify-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-bold text-[#1f3057] shadow-sm transition hover:bg-blue-50">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-4 w-4"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="1.7">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M17 20h5v-2a4 4 0 00-5-3.87M9 20H2v-2a4 4 0 015-3.87M16 3.13a4 4 0 010 7.75M8 3.13a4 4 0 000 7.75M12 14a4 4 0 100-8 4 4 0 000 8z"/>
                            </svg>
                            Tambah Guru
                        </a>
                    </div>
                </div>
            </div>

            {{-- NOTIFIKASI --}}
            @if (session('success'))
                <div class="rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-sm font-medium text-green-800 shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error') || $errors->any())
                <div class="rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700 shadow-sm">
                    {{ session('error') ?? $errors->first() }}
                </div>
            @endif

            {{-- 2. KARTU DAFTAR & TABEL GURU --}}
            <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">

                {{-- HEADER KARTU & PENCARIAN --}}
                <div class="flex flex-col gap-4 p-6 lg:flex-row lg:items-center lg:justify-between sm:px-8">
                    <div>
                        <h3 class="text-lg font-bold text-[#1f3057]">
                            Daftar Guru
                        </h3>
                        <p class="mt-0.5 text-sm text-slate-500">
                            Cari dan lihat informasi akun guru yang terdaftar.
                        </p>
                    </div>

                        <form action="{{ route('admin.guru.index') }}"
                              method="GET"
                              class="w-full lg:max-w-2xl">

                            <label class="mb-2 block text-sm font-semibold text-slate-700">
                                Cari Data Guru
                            </label>

                            <div class="flex flex-col gap-2 sm:flex-row">
                                <div class="relative flex-1">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                         class="absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400"
                                         fill="none"
                                         viewBox="0 0 24 24"
                                         stroke="currentColor">
                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              stroke-width="2"
                                              d="M21 21l-5.2-5.2m2.2-5.3a7.5 7.5 0 11-15 0 7.5 7.5 0 0115 0z"/>
                                    </svg>

                            <input type="text"
                                   name="search"
                                   value="{{ request('search') }}"
                                   placeholder="Cari NIP, nama, atau email..."
                                   class="w-full rounded-xl border-slate-300 py-2.5 pl-10 pr-4 text-sm shadow-sm focus:border-[#234a7d] focus:ring-[#234a7d]">
                        </div>

                        <button type="submit"
                                class="rounded-xl bg-[#234a7d] px-5 py-2.5 text-sm font-bold text-white transition hover:bg-[#1c3c66]">
                            Cari
                        </button>

                                @if (request('search'))
                                    <a href="{{ route('admin.guru.index') }}"
                                       class="rounded-xl border border-slate-300 px-5 py-3 text-center text-sm font-semibold text-slate-600 hover:bg-slate-50">
                                        Reset
                                    </a>
                                @endif
                            </div>
                        </form>

                        <a href="{{ route('admin.guru.create') }}"
                           class="inline-flex items-center justify-center gap-2 rounded-xl bg-green-700 px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-green-800">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-5 w-5"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="2">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M12 4v16m8-8H4"/>
                            </svg>
                            Tambah Guru
                        </a>
                    </div>

                    {{-- JUDUL TABEL --}}
                    <div class="mt-8 mb-4 flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h3 class="text-lg font-bold text-[#1f3057]">
                                Daftar Guru
                            </h3>
                            <p class="mt-1 text-sm text-slate-500">
                                Pilih tombol Lihat Detail untuk membuka informasi guru.
                            </p>
                        </div>
                    </div>

                    {{-- TABEL --}}
                    <div class="overflow-hidden rounded-xl border border-slate-200">
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-sm">

                                <thead class="bg-[#1f3258] text-white">
                                    <tr>
                                        <th class="w-16 px-5 py-4 text-center font-semibold">
                                            No.
                                        </th>
                                        <th class="px-5 py-4 text-left font-semibold">
                                            NIP
                                        </th>
                                        <th class="px-5 py-4 text-left font-semibold">
                                            Nama Guru
                                        </th>
                                        <th class="px-5 py-4 text-left font-semibold">
                                            Email
                                        </th>
                                        <th class="w-40 px-5 py-4 text-center font-semibold">
                                            Aksi
                                        </th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-slate-100 bg-white">

                                    @forelse ($gurus as $guru)
                                        <tr class="transition hover:bg-blue-50/50">

                                            <td class="px-5 py-5 text-center text-slate-500">
                                                {{ $gurus->firstItem() + $loop->index }}
                                            </td>

                                    <td class="whitespace-nowrap px-6 py-4">
                                        <span class="inline-flex rounded-lg border border-slate-200/80 bg-[#eef2f6] px-3 py-1.5 text-xs font-bold text-[#1f3057]">
                                            {{ $guru->teacher->nip ?? ($guru->nip ?? '-') }}
                                        </span>
                                    </td>

                                    <td class="min-w-48 px-6 py-4">
                                        <div class="font-bold text-slate-800">
                                            {{ $guru->name }}
                                        </div>
                                        <div class="mt-0.5 text-xs text-slate-400">
                                            Akun Guru
                                        </div>
                                    </td>

                                    <td class="min-w-52 px-6 py-4 text-slate-600">
                                        {{ $guru->email }}
                                    </td>

                                            <td class="px-5 py-5 text-center">
                                                @if (\Illuminate\Support\Facades\Route::has('admin.guru.show'))
                                                    <a href="{{ route('admin.guru.show', $guru->id) }}"
                                                       class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-lg bg-[#234a7d] px-4 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-[#1c3c66]">
                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                             class="h-4 w-4"
                                                             fill="none"
                                                             viewBox="0 0 24 24"
                                                             stroke="currentColor"
                                                             stroke-width="2">
                                                            <path stroke-linecap="round"
                                                                  stroke-linejoin="round"
                                                                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                            <path stroke-linecap="round"
                                                                  stroke-linejoin="round"
                                                                  d="M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7z"/>
                                                        </svg>
                                                        Lihat Detail
                                                    </a>
                                                @else
                                                    <span class="text-xs text-red-500">
                                                        Route detail belum tersedia
                                                    </span>
                                                @endif
                                            </td>

                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="px-5 py-14 text-center">
                                                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                         class="h-7 w-7"
                                                         fill="none"
                                                         viewBox="0 0 24 24"
                                                         stroke="currentColor"
                                                         stroke-width="1.7">
                                                        <path stroke-linecap="round"
                                                              stroke-linejoin="round"
                                                              d="M17 20h5v-2a4 4 0 00-5-3.87M9 20H2v-2a4 4 0 015-3.87M16 3.13a4 4 0 010 7.75M8 3.13a4 4 0 000 7.75M12 14a4 4 0 100-8 4 4 0 000 8z"/>
                                                    </svg>
                                                </div>

                                                <p class="mt-4 font-bold text-slate-700">
                                                    Belum ada data guru
                                                </p>
                                                <p class="mt-1 text-sm text-slate-500">
                                                    Data guru yang terdaftar akan ditampilkan di sini.
                                                </p>
                                            </td>
                                        </tr>
                                    @endforelse

                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- PAGINATION --}}
                    @if (method_exists($gurus, 'links'))
                        <div class="mt-5">
                            {{ $gurus->links() }}
                        </div>
                    @endif

                    {{-- IMPORT DAN EXPORT --}}
                    <div class="mt-8 flex flex-col gap-3 border-t border-slate-200 pt-6 sm:flex-row sm:items-center sm:justify-between">

                        <div>
                            <h3 class="font-bold text-[#1f3057]">
                                Pengelolaan Data Guru
                            </h3>
                            <p class="mt-1 text-xs text-slate-500">
                                Import atau unduh data guru menggunakan Excel.
                            </p>
                        </div>

                        <div class="flex flex-wrap gap-3">

                            <button type="button"
                                    @click="importOpen = true"
                                    class="inline-flex items-center justify-center gap-2 rounded-xl border border-blue-200 bg-blue-50 px-5 py-3 text-sm font-bold text-[#1f3057] transition hover:bg-blue-100">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="h-5 w-5"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor"
                                     stroke-width="1.8">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M12 16V4m0 0L8 8m4-4l4 4M4 14v4a2 2 0 002 2h12a2 2 0 002-2v-4"/>
                                </svg>
                                Import Excel
                            </button>

                            <a href="{{ route('admin.guru.export') }}"
                               class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#234a7d] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#1c3c66]">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="h-5 w-5"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor"
                                     stroke-width="1.8">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M12 4v12m0 0l-4-4m4 4l4-4M4 16v3a1 1 0 001 1h14a1 1 0 001-1v-3"/>
                                </svg>
                                Export Excel
                            </a>

                        </div>
                    </div>
                </div>

            </div>
        </div>

        {{-- MODAL IMPORT --}}
        <div x-show="importOpen"
             x-cloak
             x-transition.opacity
             class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4"
             @keydown.escape.window="importOpen = false">

            <div @click.outside="importOpen = false"
                 x-transition
                 class="w-full max-w-xl overflow-hidden rounded-2xl bg-white shadow-2xl">

                <div class="bg-gradient-to-r from-[#1f3057] to-[#2c4a75] px-6 py-5 text-white">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <h3 class="text-lg font-bold">Import Data Guru</h3>
                            <p class="mt-1 text-sm text-blue-100">
                                Tambahkan beberapa data guru sekaligus.
                            </p>
                        </div>

                        <button type="button"
                                @click="importOpen = false"
                                class="rounded-lg p-2 text-white/80 hover:bg-white/10 hover:text-white">
                            <span class="text-xl leading-none">&times;</span>
                        </button>
                    </div>
                </div>

                <form method="POST"
                      action="{{ route('admin.guru.import') }}"
                      enctype="multipart/form-data"
                      class="space-y-5 p-6">
                    @csrf

                    <div class="rounded-xl border border-blue-100 bg-blue-50/80 p-4">
                        <p class="text-sm font-bold text-[#1f3057]">
                            Petunjuk sebelum import
                        </p>
                        <p class="mt-1 text-sm leading-relaxed text-slate-600">
                            Pastikan file Excel menggunakan susunan kolom
                            yang sesuai dengan format sistem.
                        </p>

                        <a href="{{ route('admin.guru.export') }}"
                           class="mt-3 inline-flex items-center gap-2 text-sm font-bold text-blue-700 hover:text-blue-900 hover:underline">
                            Unduh Format Data Guru
                            <span aria-hidden="true">→</span>
                        </a>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-bold text-slate-700">
                            Pilih File Data Guru
                        </label>

                        <input type="file"
                               name="file"
                               accept=".xlsx,.xls,.csv"
                               required
                               class="block w-full rounded-xl border border-slate-300 bg-white text-sm text-slate-600 file:mr-4 file:border-0 file:bg-blue-50 file:px-4 file:py-3 file:font-semibold file:text-[#1f3057] hover:file:bg-blue-100">
                        <p class="mt-2 text-xs text-slate-500">
                            Format: XLSX, XLS, atau CSV. Ukuran maksimal 5 MB.
                        </p>
                    </div>

                    <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">
                        <button type="button"
                                @click="importOpen = false"
                                class="rounded-xl border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                            Batal
                        </button>

                        <button type="submit"
                                class="rounded-xl bg-[#234a7d] px-6 py-2.5 text-sm font-bold text-white hover:bg-[#1c3c66]">
                            Import Data Guru
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
