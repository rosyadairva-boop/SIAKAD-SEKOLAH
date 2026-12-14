<x-app-layout>

    <x-slot name="header">
        <div>
            <h2 class="text-xl font-bold" style="color:#172554;">Nilai Siswa</h2>
            <p class="text-sm mt-1" style="color:#64748b;">Pengelolaan penilaian akademik siswa</p>
        </div>
    </x-slot>

    @php
        // Sama dengan ikon menu "Nilai Siswa" di sidebar
        $ikon = 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z';
    @endphp

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Hero Section --}}
            <div class="rounded-2xl shadow-sm p-6 md:p-8 mb-8" style="background:linear-gradient(120deg,#172554,#1e40af);">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                    <div class="max-w-2xl">
                        <span class="inline-block text-xs font-bold tracking-widest mb-3" style="color:#bfdbfe;">
                            PENGELOLAAN AKADEMIK
                        </span>
                        <h3 class="text-2xl md:text-3xl font-bold mb-3" style="color:#fff;">
                            Pengelolaan Nilai Siswa
                        </h3>
                        <p class="text-sm md:text-base leading-relaxed" style="color:#e0ecff;">
                            Kelola komponen penilaian, periksa hasil belajar, dan pantau rekap nilai siswa
                            berdasarkan mata pelajaran yang Anda ampu.
                        </p>
                    </div>

                    <div class="hidden md:flex items-center justify-center rounded-2xl p-5" style="background-color:rgba(255,255,255,.14);">
                        <svg class="w-16 h-16" fill="none" viewBox="0 0 24 24" stroke="#fff" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $ikon }}"/>
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Notifikasi --}}
            @if (session('success'))
                <div class="rounded-xl p-4 mb-6 border" style="background-color:#dcfce7; border-color:#86efac; color:#166534;">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Judul Mata Pelajaran --}}
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 mb-5">
                <div>
                    <h3 class="text-xl font-bold" style="color:#1e293b;">Mata Pelajaran yang Diampu</h3>
                    <p class="text-sm mt-1" style="color:#64748b;">
                        Pilih mata pelajaran untuk melihat dan mengelola penilaian siswa.
                    </p>
                </div>
                <div class="inline-flex items-center gap-2 rounded-lg px-3 py-2 w-fit" style="background-color:#eff6ff;">
                    <span class="text-sm font-bold" style="color:#1e40af;">{{ $subjects->count() }}</span>
                    <span class="text-sm" style="color:#475569;">Mata Pelajaran</span>
                </div>
            </div>

            {{-- Card Mata Pelajaran --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @forelse ($subjects as $subject)
                    <a href="{{ route('guru.grades.classes', $subject->id) }}"
                       class="group block rounded-xl overflow-hidden transition duration-200 hover:shadow-lg"
                       style="background-color:#fff; border:1px solid #e2e8f0; text-decoration:none;">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-5">
                                <div class="w-12 h-12 rounded-xl flex items-center justify-center" style="background-color:#dbeafe;">
                                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="#1d4ed8" stroke-width="1.7">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $ikon }}"/>
                                    </svg>
                                </div>
                                <span class="text-xs font-semibold rounded-full px-3 py-1" style="background-color:#eff6ff; color:#1d4ed8;">
                                    Mata Pelajaran
                                </span>
                            </div>

                            <h4 class="text-lg font-bold" style="color:#1e293b;">{{ $subject->name }}</h4>
                            <p class="text-sm mt-2 leading-relaxed" style="color:#64748b;">
                                Kelola komponen penilaian dan pantau rekap hasil belajar siswa.
                            </p>

                            <div class="flex items-center justify-between border-t mt-5 pt-4" style="border-color:#e2e8f0;">
                                <span class="text-sm font-bold" style="color:#1d4ed8;">Lihat Penilaian</span>
                                <span class="text-lg font-bold" style="color:#1d4ed8;">→</span>
                            </div>
                        </div>
                    </a>
                @empty
                    {{-- Kondisi Belum Ada Mata Pelajaran --}}
                    <div class="col-span-full rounded-xl p-10 text-center" style="background-color:#fff; border:1px solid #e2e8f0;">
                        <div class="w-16 h-16 rounded-full mx-auto mb-4 flex items-center justify-center" style="background-color:#eff6ff;">
                            <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="#2563eb" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $ikon }}"/>
                            </svg>
                        </div>
                        <h4 class="text-lg font-bold" style="color:#1e293b;">Belum Ada Mata Pelajaran</h4>
                        <p class="text-sm mt-2" style="color:#64748b;">Belum ada mata pelajaran yang ditugaskan kepada Anda.</p>
                        <p class="text-xs mt-2" style="color:#64748b;">
                            Silakan hubungi administrator sekolah jika penugasan belum tersedia.
                        </p>
                    </div>
                @endforelse
            </div>

            {{-- Petunjuk Penggunaan --}}
            <div class="rounded-xl p-5 mt-8" style="background-color:#eff6ff; border:1px solid #bfdbfe;">
                <div class="flex items-start gap-3">
                    <div class="w-9 h-9 rounded-lg flex-shrink-0 flex items-center justify-center" style="background-color:#dbeafe;">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="#1d4ed8" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M12 2a10 10 0 100 20 10 10 0 000-20z"/>
                        </svg>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold" style="color:#1e3a8a;">Petunjuk Penggunaan</h4>
                        <p class="text-sm mt-1 leading-relaxed" style="color:#334155;">
                            Tekan kartu mata pelajaran untuk melihat daftar kelas yang Anda ajar. Kemudian pilih
                            kelas dan semester untuk membuka halaman rekap nilai siswa.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>

</x-app-layout>