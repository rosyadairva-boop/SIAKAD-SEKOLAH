<x-app-layout>
    <div class="space-y-5">

        {{-- BANNER SAMBUTAN --}}
        <section
            class="relative min-h-[300px] rounded-2xl overflow-hidden bg-[#0f2447] shadow-md"
            style="background-image: linear-gradient(90deg, rgba(10,28,58,0.95) 0%, rgba(10,28,58,0.70) 28%, rgba(10,28,58,0.10) 58%, rgba(10,28,58,0) 100%), url('{{ asset('images/foto_guru.jpeg') }}'); background-size: cover; background-position: center 35%;"
        >
            <div class="relative z-10 min-h-[300px] flex items-center p-7 md:p-10">
                <div class="max-w-lg text-white">

                    <h2 class="text-3xl md:text-4xl font-bold leading-tight">
                        Selamat Datang,
                    </h2>

                    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
                        <span class="text-3xl md:text-4xl font-bold leading-tight">
                            {{ Auth::user()->name }}!
                        </span>

                        <span class="inline-flex items-center gap-1.5 rounded-full bg-white/20 border border-white/20 px-3 py-1 text-xs font-semibold">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-amber-300" fill="none"
                                 viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
                                 stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="4"/>
                                <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/>
                            </svg>
                            Guru
                        </span>
                    </div>

                    <p class="mt-3 text-sm text-blue-100">
                        Ringkasan aktivitas akademik hari ini.
                    </p>

                    <a href="{{ route('guru.jadwal.index') }}"
                       class="mt-5 inline-flex items-center gap-2 rounded-full bg-white/15 border border-white/25 px-4 py-2 text-sm font-medium hover:bg-white/25 transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                             viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"
                             stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="4" width="18" height="18" rx="2"/>
                            <path d="M16 2v4M8 2v4M3 10h18"/>
                        </svg>
                        Aktivitas Hari Ini
                    </a>

                </div>
            </div>
        </section>


        {{-- RINGKASAN AKADEMIK --}}
        <section class="grid grid-cols-1 md:grid-cols-3 gap-4">

    {{-- JADWAL --}}
    <div class="group relative overflow-hidden rounded-xl border border-slate-200 border-l-4 border-l-[#102747] bg-gradient-to-r from-slate-50 to-white px-5 py-4 shadow-sm
                transition-all duration-300 ease-out hover:-translate-y-1 hover:shadow-xl hover:shadow-blue-900/15 hover:border-slate-300">

        {{-- Dekorasi lingkaran + badge --}}
        <div class="pointer-events-none absolute -right-[89px] -top-[89px] h-[178px] w-[178px]" aria-hidden="true">
            <div class="absolute inset-0 rounded-full bg-slate-300"></div>
            <div class="absolute inset-[10px] rounded-full bg-[#102747]"></div>
            <div class="absolute inset-[36px] rounded-full bg-[#183968]"></div>
            <div class="absolute inset-[60px] rounded-full bg-[#0b1d3f]"></div>
        </div>
        <span class="absolute right-3 top-3 z-10 rounded-full border border-white/30 bg-white/15 px-2.5 py-0.5 text-[11px] font-semibold text-white">
            Agenda
        </span>

        <div class="relative z-10">
            <div class="flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-slate-700 transition-transform duration-300 group-hover:scale-125 group-hover:-rotate-6" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"
                     stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="3" y="4" width="18" height="18" rx="2"/>
<path d="M16 2v4M8 2v4M3 10h18"/>
<path d="M8 14h.01M12 14h.01M16 14h.01M8 18h.01M12 18h.01"/>
                </svg>
                <p class="text-sm font-semibold text-slate-800">Jadwal Hari Ini</p>
            </div>

            <p class="mt-3 text-2xl font-bold text-slate-900">-- <span class="text-lg font-bold">0 Jadwal</span></p>

            <div class="mt-1 flex items-end justify-between gap-2">
                <p class="text-xs text-slate-500">Tidak ada jadwal hari ini</p>
                <a href="{{ route('guru.jadwal.index') }}"
                   class="inline-flex items-center gap-1 text-xs font-semibold text-slate-800 transition-colors group-hover:text-blue-700">
                    Lihat detail jadwal
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 transition-transform duration-300 group-hover:translate-x-1" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14M13 6l6 6-6 6"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>

    {{-- PRESENSI --}}
    <div class="group relative overflow-hidden rounded-xl border border-slate-200 border-l-4 border-l-[#102747] bg-gradient-to-r from-slate-50 to-white px-5 py-4 shadow-sm
                transition-all duration-300 ease-out hover:-translate-y-1 hover:shadow-xl hover:shadow-blue-900/15 hover:border-slate-300">

        {{-- Dekorasi lingkaran + badge --}}
        <div class="pointer-events-none absolute -right-[89px] -top-[89px] h-[178px] w-[178px]" aria-hidden="true">
            <div class="absolute inset-0 rounded-full bg-slate-300"></div>
            <div class="absolute inset-[10px] rounded-full bg-[#102747]"></div>
            <div class="absolute inset-[36px] rounded-full bg-[#183968]"></div>
            <div class="absolute inset-[60px] rounded-full bg-[#0b1d3f]"></div>
        </div>
        <span class="absolute right-3 top-3 z-10 rounded-full border border-white/30 bg-white/15 px-2.5 py-0.5 text-[11px] font-semibold text-white">
            Harian
        </span>

        <div class="relative z-10">
            <div class="flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-slate-700 transition-transform duration-300 group-hover:scale-125 group-hover:-rotate-6" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"
                     stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m9 11 3 3L22 4"/>
<path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
                </svg>
                <p class="text-sm font-semibold text-slate-800">Presensi Terisi</p>
            </div>

            <p class="mt-3 text-2xl font-bold text-slate-900">-- <span class="text-lg font-bold">0 Kelas</span></p>

            <div class="mt-1 flex items-end justify-between gap-2">
                <p class="text-xs text-slate-500">Belum ada presensi terisi</p>
                <a href="{{ route('guru.absensi.index') }}"
                   class="inline-flex items-center gap-1 text-xs font-semibold text-slate-800 transition-colors group-hover:text-blue-700">
                    Lihat detail presensi
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 transition-transform duration-300 group-hover:translate-x-1" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14M13 6l6 6-6 6"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>

    {{-- NILAI --}}
    <div class="group relative overflow-hidden rounded-xl border border-slate-200 border-l-4 border-l-[#102747] bg-gradient-to-r from-slate-50 to-white px-5 py-4 shadow-sm
                transition-all duration-300 ease-out hover:-translate-y-1 hover:shadow-xl hover:shadow-blue-900/15 hover:border-slate-300">

        {{-- Dekorasi lingkaran + badge --}}
        <div class="pointer-events-none absolute -right-[89px] -top-[89px] h-[178px] w-[178px]" aria-hidden="true">
            <div class="absolute inset-0 rounded-full bg-slate-300"></div>
            <div class="absolute inset-[10px] rounded-full bg-[#102747]"></div>
            <div class="absolute inset-[36px] rounded-full bg-[#183968]"></div>
            <div class="absolute inset-[60px] rounded-full bg-[#0b1d3f]"></div>
        </div>
        <span class="absolute right-3 top-3 z-10 rounded-full border border-white/30 bg-white/15 px-2.5 py-0.5 text-[11px] font-semibold text-white">
            Status
        </span>

        <div class="relative z-10">
            <div class="flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-slate-700 transition-transform duration-300 group-hover:scale-125 group-hover:-rotate-6" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"
                     stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
<path d="M14 2v6h6M16 13H8M16 17H8M10 9H8"/>
                </svg>
                <p class="text-sm font-semibold text-slate-800">Nilai Belum Final</p>
            </div>

            <p class="mt-3 text-2xl font-bold text-slate-900">-- <span class="text-lg font-bold">0 Nilai</span></p>

            <div class="mt-1 flex items-end justify-between gap-2">
                <p class="text-xs text-slate-500">Belum ada nilai terinput</p>
                <a href="{{ route('guru.grades.index') }}"
                   class="inline-flex items-center gap-1 text-xs font-semibold text-slate-800 transition-colors group-hover:text-blue-700">
                    Lihat detail nilai
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 transition-transform duration-300 group-hover:translate-x-1" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14M13 6l6 6-6 6"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>

        </section>


        {{-- JADWAL DAN INFORMASI --}}
        <section class="grid grid-cols-1 lg:grid-cols-3 gap-4 items-stretch">

            {{-- JADWAL MENGAJAR --}}
            <div class="lg:col-span-2 bg-white/90 rounded-xl border border-slate-200 shadow-sm overflow-hidden">

                <div class="px-5 py-4 border-t-[3px] border-[#294b78] border-b border-b-slate-100 flex justify-between items-center">
                    <div>
                        <h3 class="font-semibold text-slate-800">Jadwal Mengajar Hari Ini</h3>
                        <p class="text-xs text-slate-500 mt-1">Daftar kegiatan belajar mengajar</p>
                    </div>

                    <a href="{{ route('guru.jadwal.index') }}" class="text-xs font-semibold text-[#294b78] hover:underline">
                        Lihat Semua
                    </a>
                </div>

                <div class="p-4">
                    <div class="min-h-[230px] rounded-xl border border-blue-100 bg-blue-50/60 flex flex-col items-center justify-center text-center p-6">

                        {{-- Ilustrasi kalender + jam --}}
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 120 100" class="w-28 h-24 mb-3" fill="none" aria-hidden="true">
                            <rect x="14" y="16" width="76" height="68" rx="8" fill="#ffffff" stroke="#9db8e0" stroke-width="2"/>
                            <path d="M14 34h76" stroke="#9db8e0" stroke-width="2"/>
                            <rect x="14" y="16" width="76" height="18" rx="8" fill="#dbe8fb"/>
                            <rect x="14" y="26" width="76" height="8" fill="#dbe8fb"/>
                            <path d="M14 34h76" stroke="#9db8e0" stroke-width="2"/>
                            <rect x="30" y="8" width="5" height="16" rx="2.5" fill="#4f7fc4"/>
                            <rect x="69" y="8" width="5" height="16" rx="2.5" fill="#4f7fc4"/>
                            <g fill="#bcd0ee">
                                <rect x="24" y="42" width="10" height="8" rx="2"/>
                                <rect x="40" y="42" width="10" height="8" rx="2"/>
                                <rect x="56" y="42" width="10" height="8" rx="2"/>
                                <rect x="72" y="42" width="10" height="8" rx="2"/>
                                <rect x="24" y="56" width="10" height="8" rx="2"/>
                                <rect x="40" y="56" width="10" height="8" rx="2"/>
                                <rect x="56" y="56" width="10" height="8" rx="2"/>
                                <rect x="24" y="70" width="10" height="8" rx="2"/>
                                <rect x="40" y="70" width="10" height="8" rx="2"/>
                            </g>
                            <circle cx="88" cy="72" r="19" fill="#ffffff" stroke="#3b6bb5" stroke-width="3"/>
                            <path d="M88 61v11l7 5" stroke="#3b6bb5" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M104 14l2 5 5 2-5 2-2 5-2-5-5-2 5-2z" fill="#a9c4ec"/>
                        </svg>

                        <h4 class="font-semibold text-slate-800">
                            Belum ada jadwal hari ini
                        </h4>

                        <p class="text-sm text-slate-500 mt-1.5">
                            Belum ada informasi jadwal yang ditampilkan.
                        </p>

                        <a href="{{ route('guru.jadwal.index') }}"
                           class="mt-4 inline-flex items-center gap-2 rounded-lg bg-[#2f5ea8] hover:bg-[#274f8d] text-white text-xs font-semibold px-4 py-2 transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none"
                                 viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
                                 stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"/>
                                <path d="M21 3v5h-5"/>
                                <path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"/>
                                <path d="M8 16H3v5"/>
                            </svg>
                            Perbarui Jadwal
                        </a>

                    </div>
                </div>
            </div>


            {{-- KALENDER AKADEMIK --}}
            <div>
                @include('partials.kalender-akademik-guru')
            </div>

        </section>
    </div>
</x-app-layout>