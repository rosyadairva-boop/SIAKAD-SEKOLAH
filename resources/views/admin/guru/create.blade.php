<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-bold text-xl text-[#1E325C] leading-tight">
                Tambah Akun Guru
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Pendaftaran akun guru baru ke dalam sistem SIAKAD.
            </p>
        </div>
    </x-slot>

    <div class="py-8 bg-gray-50 min-h-screen">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Header Halaman --}}
            <div class="bg-gradient-to-r from-[#1E325C] to-[#304D7D]
                        rounded-2xl shadow-lg p-6 sm:p-8 mb-7">

                <div class="flex items-center gap-5">
                    <div class="w-16 h-16 rounded-2xl bg-white/15
                                border border-white/20 flex items-center
                                justify-center text-white text-3xl font-bold">
                        +
                    </div>

                    <div>
                        <p class="text-blue-100 text-sm font-medium">
                            PENGELOLAAN DATA GURU
                        </p>

                        <h1 class="text-2xl sm:text-3xl font-bold text-white mt-1">
                            Tambah Guru Baru
                        </h1>

                        <p class="text-blue-100 text-sm mt-2">
                            Lengkapi formulir untuk membuat akun guru.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Form Utama --}}
            <div class="bg-white rounded-2xl shadow-sm
                        border border-gray-200 overflow-hidden">

                <div class="px-6 py-5 border-b border-gray-200">
                    <h2 class="text-lg font-bold text-[#1E325C]">
                        Formulir Pendaftaran Guru
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        Masukkan informasi guru dengan benar sebelum menyimpan.
                    </p>
                </div>

                <div class="p-6 sm:p-8">

                    {{-- Pesan Kesalahan --}}
                    @if ($errors->any())
                        <div class="mb-7 p-5 rounded-xl bg-red-50
                                    border border-red-200 text-red-700">

                            <div class="flex items-start gap-3">
                                <div class="font-bold text-lg">!</div>

                                <div>
                                    <p class="font-bold text-sm">
                                        Terdapat kesalahan pada formulir.
                                    </p>

                                    <p class="text-sm mt-1">
                                        Periksa kembali informasi berikut:
                                    </p>

                                    <ul class="mt-3 ml-5 list-disc text-sm space-y-1">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('admin.guru.store') }}"
                          method="POST">
                        @csrf

                        {{-- BAGIAN 1: IDENTITAS GURU --}}
                        <div class="mb-9">

                            <div class="mb-6">
                                <h3 class="text-base font-bold text-[#1E325C]">
                                    Informasi Identitas Guru
                                </h3>

                                <p class="text-sm text-gray-500 mt-1">
                                    Masukkan nama lengkap dan nomor induk pegawai.
                                </p>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2
                                        gap-x-6 gap-y-5">

                                {{-- Nama --}}
                                <div>
                                    <label for="name"
                                           class="block text-sm font-bold
                                                  text-gray-700 mb-2">
                                        Nama Lengkap Guru
                                        <span class="text-red-500">*</span>
                                    </label>

                                    <input
                                        type="text"
                                        id="name"
                                        name="name"
                                        value="{{ old('name') }}"
                                        placeholder="Masukkan nama lengkap guru"
                                        required
                                        autofocus
                                        class="w-full rounded-xl border-gray-300
                                               focus:border-[#315B96] focus:ring
                                               focus:ring-blue-100 text-sm
                                               py-3 px-4"
                                    >

                                    @error('name')
                                        <p class="mt-2 text-sm text-red-600">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                {{-- NIP --}}
                                <div>
                                    <label for="nip"
                                           class="block text-sm font-bold
                                                  text-gray-700 mb-2">
                                        Nomor Induk Pegawai (NIP)
                                        <span class="text-red-500">*</span>
                                    </label>

                                    <input
                                        type="text"
                                        id="nip"
                                        name="nip"
                                        value="{{ old('nip') }}"
                                        placeholder="Masukkan NIP"
                                        required
                                        class="w-full rounded-xl border-gray-300
                                               focus:border-[#315B96] focus:ring
                                               focus:ring-blue-100 text-sm
                                               py-3 px-4"
                                    >

                                    @error('nip')
                                        <p class="mt-2 text-sm text-red-600">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                            </div>
                        </div>

                        <div class="border-t border-gray-200 my-8"></div>

                        {{-- BAGIAN 2: INFORMASI AKUN --}}
                        <div class="mb-8">

                            <div class="mb-6">
                                <h3 class="text-base font-bold text-[#1E325C]">
                                    Informasi Akun
                                </h3>

                                <p class="text-sm text-gray-500 mt-1">
                                    Informasi yang digunakan guru untuk masuk ke SIAKAD.
                                </p>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2
                                        gap-x-6 gap-y-5">

                                {{-- Email --}}
                                <div>
                                    <label for="email"
                                           class="block text-sm font-bold
                                                  text-gray-700 mb-2">
                                        Alamat Email
                                        <span class="text-red-500">*</span>
                                    </label>

                                    <input
                                        type="email"
                                        id="email"
                                        name="email"
                                        value="{{ old('email') }}"
                                        placeholder="contoh@email.com"
                                        required
                                        class="w-full rounded-xl border-gray-300
                                               focus:border-[#315B96] focus:ring
                                               focus:ring-blue-100 text-sm
                                               py-3 px-4"
                                    >

                                    @error('email')
                                        <p class="mt-2 text-sm text-red-600">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                {{-- Password --}}
                                <div>
                                    <label for="password"
                                           class="block text-sm font-bold
                                                  text-gray-700 mb-2">
                                        Password Akun
                                        <span class="text-red-500">*</span>
                                    </label>

                                    <input
                                        type="password"
                                        id="password"
                                        name="password"
                                        placeholder="Masukkan password"
                                        autocomplete="new-password"
                                        required
                                        class="w-full rounded-xl border-gray-300
                                               focus:border-[#315B96] focus:ring
                                               focus:ring-blue-100 text-sm
                                               py-3 px-4"
                                    >

                                    <p class="text-xs text-gray-500 mt-2">
                                        Password minimal 8 karakter.
                                    </p>

                                    @error('password')
                                        <p class="mt-2 text-sm text-red-600">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                            </div>
                        </div>

                        {{-- Catatan --}}
                        <div class="p-5 rounded-xl bg-blue-50
                                    border border-blue-100">

                            <div class="flex items-start gap-3">
                                <div class="text-[#315B96] text-lg font-bold">
                                    i
                                </div>

                                <div>
                                    <h4 class="text-sm font-bold text-[#1E325C]">
                                        Perhatian sebelum menyimpan
                                    </h4>

                                    <ul class="mt-2 text-sm text-gray-600
                                               leading-relaxed space-y-1">
                                        <li>• Pastikan nama guru sesuai dengan identitas yang sebenarnya.</li>
                                        <li>• NIP harus unik dan belum terdaftar pada guru lain.</li>
                                        <li>• Alamat email harus unik dan dapat digunakan untuk akses akun.</li>
                                        <li>• Password minimal terdiri dari 8 karakter.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        {{-- Tombol Aksi --}}
                        <div class="mt-8 pt-6 border-t border-gray-200
                                    flex flex-col-reverse sm:flex-row
                                    sm:justify-between gap-3">

                            <a href="{{ route('admin.guru.index') }}"
                               class="inline-flex justify-center items-center
                                      px-6 py-3 rounded-xl bg-gray-600
                                      hover:bg-gray-700 text-white
                                      font-bold text-sm transition">
                                ← Kembali ke Data Guru
                            </a>

                            <button type="submit"
                                    class="inline-flex justify-center items-center
                                           px-7 py-3 rounded-xl bg-[#1E325C]
                                           hover:bg-[#304D7D] text-white
                                           font-bold text-sm transition shadow-sm">
                                Simpan Akun Guru
                            </button>

                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>