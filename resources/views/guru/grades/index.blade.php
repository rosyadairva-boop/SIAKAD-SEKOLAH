<x-app-layout>

    <x-slot name="header">
        <div>
            <h2 class="text-xl font-bold" style="color:#172554;">Nilai Siswa</h2>
            <p class="text-sm mt-1" style="color:#64748b;">Pengelolaan penilaian akademik siswa</p>
        </div>
    </x-slot>

    <style>
        .gr-wrap { background:#fff; border-radius:16px; overflow:hidden; box-shadow:0 1px 3px rgba(15,23,42,.08); }

        /* HEADER */
        .gr-head { display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:24px; padding:32px 36px; color:#fff;
            background:linear-gradient(120deg,#172554,#1e40af); }
        .gr-label { display:inline-block; font-size:12px; font-weight:700; letter-spacing:.1em; color:#bfdbfe; margin-bottom:12px; }
        .gr-title { font-size:30px; font-weight:700; margin:0 0 12px; }
        .gr-desc { font-size:16px; line-height:1.6; color:#e0ecff; max-width:680px; margin:0; }
        .gr-logo { flex-shrink:0; display:flex; align-items:center; justify-content:center; padding:20px; border-radius:16px; background:rgba(255,255,255,.14); }
        .gr-logo svg { width:64px; height:64px; }

        /* BODY (latar putih kebiruan) */
        .gr-body { padding:28px 36px 36px; background:linear-gradient(160deg,#f5f8ff 0%,#e7eefc 55%,#dbe6fa 100%); }
        .gr-alert { border-radius:12px; padding:14px 16px; margin-bottom:20px; background:#dcfce7; border:1px solid #86efac; color:#166534; }

        .gr-top { display:flex; flex-wrap:wrap; justify-content:space-between; align-items:flex-end; gap:12px; margin-bottom:20px; }
        .gr-h { font-size:20px; font-weight:700; color:#1e293b; margin:0; }
        .gr-sub { font-size:14px; color:#64748b; margin:4px 0 0; }
        .gr-count { display:inline-flex; align-items:center; gap:8px; padding:8px 14px; border-radius:10px; background:#fff; border:1px solid #d3e0f5; }
        .gr-count b { font-size:14px; color:#1e40af; }
        .gr-count span { font-size:14px; color:#475569; }

        /* KARTU MATA PELAJARAN */
        .gr-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(260px,1fr)); gap:20px; }
        .gr-card { display:block; background:#fff; border:1px solid #d3e0f5; border-radius:14px; padding:22px; text-decoration:none;
            box-shadow:0 2px 8px rgba(30,58,138,.08); transition:transform .2s ease, box-shadow .2s ease, border-color .2s ease; }
        .gr-card:hover { transform:translateY(-4px); box-shadow:0 12px 24px rgba(30,58,138,.16); border-color:#9db8e8; }
        .gr-card-top { display:flex; align-items:center; justify-content:space-between; margin-bottom:20px; }
        .gr-icon { width:48px; height:48px; display:flex; align-items:center; justify-content:center; border-radius:12px; background:#dbeafe; transition:background-color .2s; }
        .gr-icon svg { width:24px; height:24px; }
        .gr-card:hover .gr-icon { background:#c3d8fb; }
        .gr-tag { font-size:12px; font-weight:600; padding:4px 12px; border-radius:99px; background:#eff6ff; color:#1d4ed8; }
        .gr-name { font-size:18px; font-weight:700; color:#1e293b; margin:0; }
        .gr-text { font-size:14px; line-height:1.6; color:#64748b; margin:8px 0 0; }
        .gr-foot { display:flex; align-items:center; justify-content:space-between; margin-top:20px; padding-top:16px; border-top:1px solid #e2e8f0; color:#1d4ed8; }
        .gr-foot span:first-child { font-size:14px; font-weight:700; }
        .gr-arrow { font-size:18px; font-weight:700; transition:transform .2s ease; }
        .gr-card:hover .gr-arrow { transform:translateX(5px); }

        /* KOSONG */
        .gr-empty { grid-column:1 / -1; text-align:center; padding:40px 20px; border-radius:14px; background:#fff; border:1px solid #d3e0f5; }
        .gr-empty-icon { width:64px; height:64px; margin:0 auto 16px; display:flex; align-items:center; justify-content:center; border-radius:50%; background:#eff6ff; }
        .gr-empty-icon svg { width:32px; height:32px; }

        /* PETUNJUK */
        .gr-note { display:flex; align-items:flex-start; gap:12px; margin-top:28px; padding:18px 20px; border-radius:12px; background:#eff6ff; border:1px solid #bfdbfe; }
        .gr-note-icon { flex-shrink:0; width:36px; height:36px; display:flex; align-items:center; justify-content:center; border-radius:8px; background:#dbeafe; }
        .gr-note-icon svg { width:20px; height:20px; }

        @media (max-width:640px) { .gr-head { padding:24px 20px; } .gr-body { padding:20px; } .gr-logo { display:none; } }
    </style>

    @php
        // Sama dengan ikon menu "Nilai Siswa" di sidebar
        $ikon = 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z';
    @endphp

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="gr-wrap">

                {{-- Hero Section --}}
                <div class="gr-head">
                    <div>
                        <span class="gr-label">PENGELOLAAN AKADEMIK</span>
                        <h3 class="gr-title">Pengelolaan Nilai Siswa</h3>
                        <p class="gr-desc">
                            Kelola komponen penilaian, periksa hasil belajar, dan pantau rekap nilai siswa
                            berdasarkan mata pelajaran yang Anda ampu.
                        </p>
                    </div>

                    <div class="gr-logo">
                        <svg fill="none" viewBox="0 0 24 24" stroke="#fff" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $ikon }}"/>
                        </svg>
                    </div>
                </div>

                <div class="gr-body">

                    {{-- Notifikasi --}}
                    @if (session('success'))
                        <div class="gr-alert">{{ session('success') }}</div>
                    @endif

                    {{-- Judul Mata Pelajaran --}}
                    <div class="gr-top">
                        <div>
                            <h3 class="gr-h">Mata Pelajaran yang Diampu</h3>
                            <p class="gr-sub">Pilih mata pelajaran untuk melihat dan mengelola penilaian siswa.</p>
                        </div>
                        <div class="gr-count">
                            <b>{{ $subjects->count() }}</b>
                            <span>Mata Pelajaran</span>
                        </div>
                    </div>

                    {{-- Card Mata Pelajaran --}}
                    <div class="gr-grid">
                        @forelse ($subjects as $subject)
                            <a href="{{ route('guru.grades.classes', $subject->id) }}" class="gr-card">
                                <div class="gr-card-top">
                                    <div class="gr-icon">
                                        <svg fill="none" viewBox="0 0 24 24" stroke="#1d4ed8" stroke-width="1.7">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $ikon }}"/>
                                        </svg>
                                    </div>
                                    <span class="gr-tag">Mata Pelajaran</span>
                                </div>

                                <h4 class="gr-name">{{ $subject->name }}</h4>
                                <p class="gr-text">Kelola komponen penilaian dan pantau rekap hasil belajar siswa.</p>

                                <div class="gr-foot">
                                    <span>Lihat Penilaian</span>
                                    <span class="gr-arrow">→</span>
                                </div>
                            </a>
                        @empty
                            {{-- Kondisi Belum Ada Mata Pelajaran --}}
                            <div class="gr-empty">
                                <div class="gr-empty-icon">
                                    <svg fill="none" viewBox="0 0 24 24" stroke="#2563eb" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $ikon }}"/>
                                    </svg>
                                </div>
                                <h4 class="gr-name">Belum Ada Mata Pelajaran</h4>
                                <p class="gr-text">Belum ada mata pelajaran yang ditugaskan kepada Anda.</p>
                                <p class="gr-text" style="font-size:12px;">
                                    Silakan hubungi administrator sekolah jika penugasan belum tersedia.
                                </p>
                            </div>
                        @endforelse
                    </div>

                    {{-- Petunjuk Penggunaan --}}
                    <div class="gr-note">
                        <div class="gr-note-icon">
                            <svg fill="none" viewBox="0 0 24 24" stroke="#1d4ed8" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M12 2a10 10 0 100 20 10 10 0 000-20z"/>
                            </svg>
                        </div>
                        <div>
                            <h4 style="font-size:14px; font-weight:700; color:#1e3a8a; margin:0;">Petunjuk Penggunaan</h4>
                            <p style="font-size:14px; line-height:1.6; color:#334155; margin:4px 0 0;">
                                Tekan kartu mata pelajaran untuk melihat daftar kelas yang Anda ajar. Kemudian pilih
                                kelas dan semester untuk membuka halaman rekap nilai siswa.
                            </p>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>

</x-app-layout>