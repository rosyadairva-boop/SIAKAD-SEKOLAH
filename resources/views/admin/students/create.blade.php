{{-- resources/views/admin/students/create.blade.php --}}

<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">
            Tambah Data Murid
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                {{-- HEADER HALAMAN --}}
                <div class="relative overflow-hidden bg-[#1f3057] px-6 py-8 sm:px-9">
                    <div class="relative z-10">
                        <span class="inline-flex rounded-full border border-white/20 bg-white/10 px-3 py-1 text-xs font-semibold tracking-wide text-blue-100">
                            ADMINISTRASI SEKOLAH
                        </span>

                        <h1 class="mt-4 text-2xl font-extrabold text-white sm:text-3xl">
                            Tambah Data Murid
                        </h1>

                        <p class="mt-3 max-w-2xl text-sm leading-7 text-slate-200">
                            Lengkapi formulir berikut untuk menambahkan data murid
                            baru ke dalam sistem informasi akademik sekolah.
                        </p>
                    </div>

                    {{-- DEKORASI --}}
                    <div class="pointer-events-none absolute -right-12 -top-24 h-64 w-64 rounded-full border-[30px] border-white/5"></div>
                    <div class="pointer-events-none absolute -bottom-32 right-32 h-56 w-56 rounded-full border-[25px] border-white/5"></div>
                </div>

                <div class="p-6 sm:p-9">

                    {{-- JUDUL FORM --}}
                    <div class="mb-7 border-b border-slate-200 pb-5">
                        <h3 class="text-lg font-bold text-[#1f3057]">
                            Formulir Data Murid
                        </h3>

                        <p class="mt-1 text-sm text-slate-500">
                            Silakan isi informasi murid pada kolom yang tersedia.
                        </p>
                    </div>

                    {{-- NOTIFIKASI VALIDASI --}}
                    @if ($errors->any())
                        <div class="mb-7 rounded-xl border border-red-200 bg-red-50 p-5 text-sm text-red-700">
                            <div class="flex items-center gap-2 font-bold">
                                <span class="flex h-6 w-6 items-center justify-center rounded-full bg-red-100">
                                    !
                                </span>
                                Data belum dapat disimpan
                            </div>

                            <ul class="mt-3 list-inside list-disc space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- FORMULIR --}}
                    <form action="{{ route('admin.students.store') }}" method="POST">
                        @csrf

                        <div class="space-y-6">

                            {{-- IDENTITAS MURID --}}
                            <div>
                                <div class="mb-5">
                                    <h4 class="font-bold text-[#1f3057]">
                                        Identitas Murid
                                    </h4>
                                    <p class="mt-1 text-xs text-slate-500">
                                        Masukkan informasi identitas dasar murid.
                                    </p>
                                </div>

                                <div class="grid gap-6 md:grid-cols-2">

                                    {{-- NIS --}}
                                    <div>
                                        <label for="nis"
                                               class="mb-2 block text-sm font-semibold text-slate-700">
                                            NIS <span class="text-red-500">*</span>
                                        </label>

                                        <input type="text"
                                               name="nis"
                                               id="nis"
                                               value="{{ old('nis') }}"
                                               placeholder="Masukkan NIS murid"
                                               required
                                               class="w-full rounded-xl border-slate-300 px-4 py-3 text-sm shadow-sm transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-blue-500">

                                        @error('nis')
                                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    {{-- NAMA --}}
                                    <div>
                                        <label for="name"
                                               class="mb-2 block text-sm font-semibold text-slate-700">
                                            Nama Lengkap <span class="text-red-500">*</span>
                                        </label>

                                        <input type="text"
                                               name="name"
                                               id="name"
                                               value="{{ old('name') }}"
                                               placeholder="Masukkan nama lengkap murid"
                                               required
                                               class="w-full rounded-xl border-slate-300 px-4 py-3 text-sm shadow-sm transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-blue-500">

                                        @error('name')
                                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    {{-- JENIS KELAMIN --}}
                                    <div>
                                        <label for="gender"
                                               class="mb-2 block text-sm font-semibold text-slate-700">
                                            Jenis Kelamin <span class="text-red-500">*</span>
                                        </label>

                                        <select name="gender"
                                                id="gender"
                                                required
                                                class="w-full rounded-xl border-slate-300 px-4 py-3 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                            <option value="">Pilih Jenis Kelamin</option>
                                            <option value="L" {{ old('gender') == 'L' ? 'selected' : '' }}>
                                                Laki-laki
                                            </option>
                                            <option value="P" {{ old('gender') == 'P' ? 'selected' : '' }}>
                                                Perempuan
                                            </option>
                                        </select>

                                        @error('gender')
                                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    {{-- TANGGAL LAHIR --}}
                                    <div>
                                        <label for="birth_date"
                                               class="mb-2 block text-sm font-semibold text-slate-700">
                                            Tanggal Lahir
                                        </label>

                                        <input type="date"
                                               name="birth_date"
                                               id="birth_date"
                                               value="{{ old('birth_date') }}"
                                               class="w-full rounded-xl border-slate-300 px-4 py-3 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">

                                        @error('birth_date')
                                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                </div>

                                {{-- ALAMAT --}}
                                <div class="mt-6">
                                    <label for="address"
                                           class="mb-2 block text-sm font-semibold text-slate-700">
                                        Alamat
                                    </label>

                                    <textarea name="address"
                                              id="address"
                                              rows="3"
                                              placeholder="Masukkan alamat lengkap murid"
                                              class="w-full rounded-xl border-slate-300 px-4 py-3 text-sm shadow-sm placeholder:text-slate-400 focus:border-blue-500 focus:ring-blue-500">{{ old('address') }}</textarea>

                                    @error('address')
                                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            {{-- INFORMASI AKADEMIK --}}
                            <div class="border-t border-slate-200 pt-6">
                                <div class="mb-5">
                                    <h4 class="font-bold text-[#1f3057]">
                                        Informasi Akademik
                                    </h4>
                                    <p class="mt-1 text-xs text-slate-500">
                                        Tentukan kelas dan status murid.
                                    </p>
                                </div>

                                <div class="grid gap-6 md:grid-cols-2">

                                    {{-- KELAS --}}
                                    <div>
                                        <label for="class_id"
                                               class="mb-2 block text-sm font-semibold text-slate-700">
                                            Kelas <span class="text-red-500">*</span>
                                        </label>

                                        <select name="class_id"
                                                id="class_id"
                                                required
                                                class="w-full rounded-xl border-slate-300 px-4 py-3 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                            <option value="">Pilih Kelas</option>

                                            @foreach ($classes as $class)
                                                <option value="{{ $class->id }}"
                                                    {{ old('class_id') == $class->id ? 'selected' : '' }}>
                                                    {{ $class->class_name }}
                                                </option>
                                            @endforeach
                                        </select>

                                        @error('class_id')
                                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    {{-- STATUS --}}
                                    <div>
                                        <label for="status"
                                               class="mb-2 block text-sm font-semibold text-slate-700">
                                            Status Siswa <span class="text-red-500">*</span>
                                        </label>

                                        <select name="status"
                                                id="status"
                                                required
                                                class="w-full rounded-xl border-slate-300 px-4 py-3 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                            <option value="aktif" {{ old('status', 'aktif') == 'aktif' ? 'selected' : '' }}>
                                                Aktif
                                            </option>
                                            <option value="berhenti" {{ old('status') == 'berhenti' ? 'selected' : '' }}>
                                                Berhenti
                                            </option>
                                            <option value="alumni" {{ old('status') == 'alumni' ? 'selected' : '' }}>
                                                Alumni
                                            </option>
                                        </select>

                                        @error('status')
                                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                </div>
                            </div>

                        </div>

                        {{-- TOMBOL AKSI --}}
                        <div class="mt-9 flex flex-col-reverse gap-3 border-t border-slate-200 pt-6 sm:flex-row sm:justify-end">

                            <a href="{{ route('admin.students.active') }}"
                               class="inline-flex min-h-[48px] items-center justify-center rounded-xl border border-slate-300 bg-white px-6 py-3 text-sm font-bold text-slate-700 transition hover:bg-slate-50">
                                ← Kembali
                            </a>

                            <button type="submit"
                                    class="inline-flex min-h-[48px] items-center justify-center gap-2 rounded-xl bg-blue-700 px-7 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="h-5 w-5"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor"
                                     stroke-width="2">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M5 13l4 4L19 7"/>
                                </svg>
                                Simpan Data
                            </button>

                        </div>

                        <p class="mt-4 text-xs text-slate-400">
                            <span class="text-red-500">*</span>
                            Kolom bertanda bintang wajib diisi.
                        </p>

                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>