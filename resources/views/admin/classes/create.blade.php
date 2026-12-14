<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Data Kelas
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                {{-- Header Form --}}
                <div class="bg-gradient-to-r from-[#1f3258] to-[#315b96] px-6 py-7 sm:px-8">
                    <div class="flex items-center gap-4">
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-white/15 text-white">
                            <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                      d="M12 4v16m8-8H4"/>
                            </svg>
                        </div>

                        <div>
                            <h1 class="text-xl font-bold text-white sm:text-2xl">
                                Tambahkan Kelas Baru
                            </h1>
                            <p class="mt-1 text-sm text-blue-100">
                                Lengkapi informasi akademik untuk mendaftarkan kelas baru ke dalam SIAKAD.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="p-6 sm:p-8">

                    {{-- Notifikasi Kesalahan --}}
                    @if ($errors->any())
                        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4">
                            <div class="flex items-start gap-3">
                                <svg class="mt-0.5 h-5 w-5 shrink-0 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M12 9v4m0 4h.01M10.3 3.9L2.6 17.2A2 2 0 004.3 20h15.4a2 2 0 001.7-2.8L13.7 3.9a2 2 0 00-3.4 0z"/>
                                </svg>

                                <div>
                                    <p class="font-semibold text-red-800">
                                        Terdapat kesalahan pada formulir.
                                    </p>
                                    <ul class="mt-2 list-disc space-y-1 pl-5 text-sm text-red-700">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Judul Bagian --}}
                    <div class="mb-7 border-b border-slate-200 pb-5">
                        <h3 class="text-lg font-bold text-[#1f3258]">
                            Informasi Akademik
                        </h3>
                        <p class="mt-1 text-sm text-slate-500">
                            Masukkan informasi dasar kelas pada kolom berikut.
                            Kolom bertanda <span class="font-bold text-red-500">*</span> wajib diisi.
                        </p>
                    </div>

                    <form action="{{ route('admin.classes.store') }}" method="POST">
                        @csrf

                        <div class="grid grid-cols-1 gap-x-6 gap-y-6 sm:grid-cols-2">

                            {{-- Nama Kelas --}}
                            <div>
                                <label for="class_name" class="mb-2 block text-sm font-semibold text-slate-700">
                                    Nama Kelas <span class="text-red-500">*</span>
                                </label>

                                <input
                                    type="text"
                                    id="class_name"
                                    name="class_name"
                                    value="{{ old('class_name') }}"
                                    placeholder="Contoh: A"
                                    required
                                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-800 shadow-sm transition placeholder:text-slate-400 focus:border-[#315b96] focus:ring-2 focus:ring-blue-100 @error('class_name') border-red-400 @enderror"
                                >

                                @error('class_name')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror

                                <p class="mt-2 text-xs text-slate-500">
                                    Masukkan nama atau kode kelas.
                                </p>
                            </div>

                            {{-- Tingkat --}}
                            <div>
                                <label for="grade" class="mb-2 block text-sm font-semibold text-slate-700">
                                    Tingkat Kelas <span class="text-red-500">*</span>
                                </label>

                                <input
                                    type="text"
                                    id="grade"
                                    name="grade"
                                    value="{{ old('grade') }}"
                                    placeholder="Contoh: X"
                                    required
                                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-800 shadow-sm transition placeholder:text-slate-400 focus:border-[#315b96] focus:ring-2 focus:ring-blue-100 @error('grade') border-red-400 @enderror"
                                >

                                @error('grade')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror

                                <p class="mt-2 text-xs text-slate-500">
                                    Contoh tingkat: X, XI, atau XII.
                                </p>
                            </div>

                            {{-- Tahun Ajaran --}}
                            <div class="sm:col-span-2">
                                <label for="academic_year" class="mb-2 block text-sm font-semibold text-slate-700">
                                    Tahun Ajaran <span class="text-red-500">*</span>
                                </label>

                                <input
                                    type="text"
                                    id="academic_year"
                                    name="academic_year"
                                    value="{{ old('academic_year') }}"
                                    placeholder="Contoh: 2026/2027"
                                    required
                                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-800 shadow-sm transition placeholder:text-slate-400 focus:border-[#315b96] focus:ring-2 focus:ring-blue-100 @error('academic_year') border-red-400 @enderror"
                                >

                                @error('academic_year')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror

                                <p class="mt-2 text-xs text-slate-500">
                                    Gunakan format tahun ajaran, misalnya 2026/2027.
                                </p>
                            </div>

                        </div>

                        {{-- Catatan --}}
                        <div class="mt-8 rounded-xl border border-blue-100 bg-blue-50 p-4">
                            <div class="flex items-start gap-3">
                                <svg class="mt-0.5 h-5 w-5 shrink-0 text-[#315b96]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M13 16h-1v-4h-1m1-4h.01M12 22a10 10 0 110-20 10 10 0 010 20z"/>
                                </svg>

                                <div>
                                    <p class="text-sm font-bold text-[#1f3258]">
                                        Petunjuk Pengisian
                                    </p>
                                    <p class="mt-1 text-sm leading-relaxed text-slate-600">
                                        Pastikan nama kelas, tingkat, dan tahun ajaran sudah benar.
                                        Data tersebut akan digunakan sebagai identitas kelas dalam
                                        pengelolaan data murid dan kegiatan akademik.
                                    </p>
                                </div>
                            </div>
                        </div>

                        {{-- Tombol Aksi --}}
                        <div class="mt-8 flex flex-col-reverse gap-3 border-t border-slate-200 pt-6 sm:flex-row sm:items-center sm:justify-between">

                            <a href="{{ route('admin.classes.index') }}"
                               class="inline-flex items-center justify-center gap-2 rounded-xl bg-slate-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-slate-700">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M15 19l-7-7 7-7"/>
                                </svg>
                                Kembali
                            </a>

                            <button type="submit"
                                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#1f3258] px-7 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#315b96] focus:outline-none focus:ring-2 focus:ring-blue-300 focus:ring-offset-2">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M5 13l4 4L19 7"/>
                                </svg>
                                Simpan Data Kelas
                            </button>

                        </div>
                    </form>
                </div>
            </div>

            <p class="mt-4 text-center text-xs text-slate-400">
                Sistem Informasi Akademik (SIAKAD)
            </p>

        </div>
    </div>
</x-app-layout>